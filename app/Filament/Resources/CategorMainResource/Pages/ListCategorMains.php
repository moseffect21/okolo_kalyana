<?php

namespace App\Filament\Resources\CategorMainResource\Pages;

use App\Filament\Resources\CategorMainResource;
use Filament\Actions;

use Filament\Resources\Pages\ListRecords;

class ListCategorMains extends ListRecords
{
    protected static string $resource = CategorMainResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
