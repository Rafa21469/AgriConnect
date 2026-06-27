<?php

namespace App\Filament\Resources\MemberReports;

use App\Filament\Resources\MemberReports\Pages\ListMemberReports;
use App\Models\MemberReport;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MemberReportResource extends Resource
{
    protected static ?string $model = MemberReport::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFlag;

    protected static string|\UnitEnum|null $navigationGroup = 'Lainnya';

    protected static ?string $navigationLabel = 'Laporan Anggota';

    protected static ?string $modelLabel = 'Laporan Anggota';

    protected static ?string $pluralModelLabel = 'Laporan Anggota';

    protected static ?string $slug = 'member-reports';

    protected static ?int $navigationSort = 91;

    public static function getNavigationBadge(): ?string
    {
        $count = MemberReport::where('status', MemberReport::STATUS_OPEN)->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'danger';
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['conversation', 'reportedUser', 'reporter']))
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('conversation.name')
                    ->label('Grup')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('reportedUser.name')
                    ->label('Dilaporkan')
                    ->weight('bold')
                    ->searchable(),
                TextColumn::make('reporter.name')
                    ->label('Pelapor')
                    ->searchable(),
                TextColumn::make('reason')
                    ->label('Alasan')
                    ->limit(60)
                    ->wrap(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => $state === MemberReport::STATUS_REVIEWED ? 'Ditinjau' : 'Baru')
                    ->color(fn (string $state) => $state === MemberReport::STATUS_REVIEWED ? 'gray' : 'danger'),
                TextColumn::make('created_at')
                    ->label('Dilaporkan pada')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->recordActions([
                Action::make('review')
                    ->label('Tandai Ditinjau')
                    ->icon(Heroicon::OutlinedCheck)
                    ->visible(fn (MemberReport $record) => $record->status === MemberReport::STATUS_OPEN)
                    ->requiresConfirmation()
                    ->action(function (MemberReport $record) {
                        $record->update(['status' => MemberReport::STATUS_REVIEWED]);

                        Notification::make()
                            ->title('Laporan ditandai sudah ditinjau')
                            ->success()
                            ->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMemberReports::route('/'),
        ];
    }
}
