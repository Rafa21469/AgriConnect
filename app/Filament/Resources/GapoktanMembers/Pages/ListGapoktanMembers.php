<?php

namespace App\Filament\Resources\GapoktanMembers\Pages;

use App\Filament\Resources\GapoktanMembers\GapoktanMemberResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGapoktanMembers extends ListRecords
{
    protected static string $resource = GapoktanMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
