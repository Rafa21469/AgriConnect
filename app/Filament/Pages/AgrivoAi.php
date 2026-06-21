<?php

namespace App\Filament\Pages;

use BackedEnum;
use Filament\Pages\Page;

class AgrivoAi extends Page
{
    protected static string | BackedEnum | null $navigationIcon = 'lucide-bot';

    protected static ?string $navigationLabel = 'Agrivo AI';

    protected static ?int $navigationSort = 100;

    protected static ?string $slug = 'agrivo-ai';

    protected static ?string $title = 'Agrivo AI';

    protected string $view = 'filament.pages.agrivo-ai';
}
