<?php

namespace App\Filament\Resources\TaplinkCategoryResource\Pages;

use App\Filament\Resources\TaplinkCategoryResource;
use Filament\Actions;

use Filament\Resources\Pages\EditRecord;

class EditTaplinkCategory extends EditRecord
{
    protected static string $resource = TaplinkCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
