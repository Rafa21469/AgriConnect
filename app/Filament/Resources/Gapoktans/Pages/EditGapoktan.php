<?php

namespace App\Filament\Resources\Gapoktans\Pages;

use App\Filament\Resources\Gapoktans\GapoktanResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGapoktan extends EditRecord
{
    protected static string $resource = GapoktanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
