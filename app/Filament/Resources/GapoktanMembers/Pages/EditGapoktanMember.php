<?php

namespace App\Filament\Resources\GapoktanMembers\Pages;

use App\Filament\Resources\GapoktanMembers\GapoktanMemberResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGapoktanMember extends EditRecord
{
    protected static string $resource = GapoktanMemberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
