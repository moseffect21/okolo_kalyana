<?php

namespace App\Filament\Resources\CoalResource\Pages;

use App\Filament\Resources\CoalResource;
use Filament\Actions;

use Filament\Resources\Pages\EditRecord;

class EditCoal extends EditRecord
{
    protected static string $resource = CoalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
