<?php

namespace App\Filament\Resources\BowlResource\Pages;

use App\Filament\Resources\BowlResource;
use Filament\Actions;

use Filament\Resources\Pages\ListRecords;

class ListBowls extends ListRecords
{
    protected static string $resource = BowlResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
