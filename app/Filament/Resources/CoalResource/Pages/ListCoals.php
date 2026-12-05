<?php

namespace App\Filament\Resources\CoalResource\Pages;

use App\Filament\Resources\CoalResource;
use Filament\Actions;

use Filament\Resources\Pages\ListRecords;

class ListCoals extends ListRecords
{
    protected static string $resource = CoalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
