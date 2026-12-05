<?php

namespace App\Filament\Resources\TobaccoResource\Pages;

use App\Filament\Resources\TobaccoResource;
use Filament\Actions;

use Filament\Resources\Pages\ListRecords;

class ListTobaccos extends ListRecords
{
    protected static string $resource = TobaccoResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
