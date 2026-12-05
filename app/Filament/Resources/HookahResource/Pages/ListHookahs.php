<?php

namespace App\Filament\Resources\HookahResource\Pages;

use App\Filament\Resources\HookahResource;
use Filament\Actions;

use Filament\Resources\Pages\ListRecords;

class ListHookahs extends ListRecords
{
    protected static string $resource = HookahResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
