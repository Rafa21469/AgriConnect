<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;

class AgrivoAi extends Page
{
    protected static string | BackedEnum | null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static ?string $navigationLabel = 'Agrivo AI';

    protected static ?int $navigationSort = 100;

    protected static ?string $slug = 'agrivo-ai';

    protected static ?string $title = 'Agrivo AI';

    protected string $view = 'filament.pages.agrivo-ai';
}
