<?php

namespace App\Filament\Resources\TobaccoFillerResource\Pages;

use App\Filament\Resources\TobaccoFillerResource;
use Filament\Actions;

use Filament\Resources\Pages\ListRecords;

class ListTobaccoFillers extends ListRecords
{
    protected static string $resource = TobaccoFillerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
