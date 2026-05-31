<?php

namespace App\Filament\Resources\Gapoktans\Pages;

use App\Filament\Resources\Gapoktans\GapoktanResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGapoktans extends ListRecords
{
    protected static string $resource = GapoktanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
