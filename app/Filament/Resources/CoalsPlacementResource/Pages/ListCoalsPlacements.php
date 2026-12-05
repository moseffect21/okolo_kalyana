<?php

namespace App\Filament\Resources\CoalsPlacementResource\Pages;

use App\Filament\Resources\CoalsPlacementResource;
use Filament\Actions;

use Filament\Resources\Pages\ListRecords;

class ListCoalsPlacements extends ListRecords
{
    protected static string $resource = CoalsPlacementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
