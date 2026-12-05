<?php

namespace App\Filament\Resources\TaplinkCategoryResource\Pages;

use App\Filament\Resources\TaplinkCategoryResource;
use Filament\Actions;

use Filament\Resources\Pages\ListRecords;

class ListTaplinkCategories extends ListRecords
{
    protected static string $resource = TaplinkCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
