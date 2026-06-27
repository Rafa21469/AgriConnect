<?php

namespace App\Filament\Resources\SupportTickets;

use App\Events\SupportMessageSent;
use App\Filament\Resources\SupportTickets\Pages\ListSupportTickets;
use App\Models\AppNotification;
use App\Models\SupportTicket;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SupportTicketResource extends Resource
{
    protected static ?string $model = SupportTicket::class;

    protected static string|BackedEnum|null $navigationIcon = 'lucide-message-circle-more';

    protected static string|\UnitEnum|null $navigationGroup = 'Lainnya';

    protected static ?string $navigationLabel = 'Customer Service';

    protected static ?string $modelLabel = 'Tiket Customer Service';

    protected static ?string $pluralModelLabel = 'Customer Service';

    protected static ?string $slug = 'support-tickets';

    protected static ?int $navigationSort = 90;

    public static function getNavigationBadge(): ?string
    {
        $count = SupportTicket::whereHas('unreadFromUser')->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->withCount('unreadFromUser')->with(['user', 'latestMessage']))
            ->defaultSort('last_message_at', 'desc')
            ->columns([
                TextColumn::make('user.name')
                    ->label('Pengirim')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('user.role')
                    ->label('Peran')
                    ->badge(),
                TextColumn::make('latestMessage.body')
                    ->label('Pesan terakhir')
                    ->limit(50)
                    ->placeholder('Belum ada pesan'),
                TextColumn::make('unread_from_user_count')
                    ->label('Belum dibaca')
                    ->badge()
                    ->color('danger')
                    ->formatStateUsing(fn ($state) => $state > 0 ? $state . ' baru' : '-'),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (SupportTicket $record) => $record->statusLabel())
                    ->color(fn (string $state) => $state === SupportTicket::STATUS_CLOSED ? 'gray' : 'success'),
                TextColumn::make('last_message_at')
                    ->label('Aktivitas terakhir')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->placeholder('-'),
            ])
            ->recordActions([
                Action::make('reply')
                    ->label('Lihat & Balas')
                    ->icon(Heroicon::OutlinedChatBubbleLeftRight)
                    ->modalHeading(fn (SupportTicket $record) => 'Percakapan dengan ' . $record->user->name)
                    ->modalSubmitActionLabel('Kirim Balasan')
                    ->modalContent(function (SupportTicket $record) {
                        $record->messages()
                            ->where('is_admin', false)
                            ->whereNull('read_at')
                            ->update(['read_at' => now()]);

                        return view('filament.support.thread', [
                            'messages' => $record->messages()->with('sender')->get(),
                        ]);
                    })
                    ->schema([
                        Textarea::make('body')
                            ->label('Balasan')
                            ->placeholder('Tulis balasan untuk pengguna...')
                            ->required()
                            ->rows(3),
                    ])
                    ->action(function (array $data, SupportTicket $record) {
                        $message = $record->messages()->create([
                            'sender_id' => auth()->id(),
                            'is_admin' => true,
                            'body' => $data['body'],
                        ]);

                        $record->forceFill([
                            'status' => SupportTicket::STATUS_OPEN,
                            'last_message_at' => $message->created_at,
                        ])->save();

                        broadcast(new SupportMessageSent($message->load('sender')));

                        AppNotification::record(
                            $record->user_id,
                            AppNotification::TYPE_SUPPORT_REPLY,
                            'Balasan Customer Service',
                            (string) str($data['body'])->limit(80),
                            route('support.index'),
                        );

                        Notification::make()
                            ->title('Balasan terkirim')
                            ->success()
                            ->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListSupportTickets::route('/'),
        ];
    }
}
