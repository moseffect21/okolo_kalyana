<?php

namespace App\Filament\Resources\CoalsPlacementResource\Pages;

use App\Filament\Resources\CoalsPlacementResource;
use Filament\Actions;

use Filament\Resources\Pages\EditRecord;

class EditCoalsPlacement extends EditRecord
{
    protected static string $resource = CoalsPlacementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
