<?php

namespace App\Filament\Resources\HookahBlockResource\Pages;

use App\Filament\Resources\HookahBlockResource;
use Filament\Actions;

use Filament\Resources\Pages\ListRecords;

class ListHookahBlocks extends ListRecords
{
    protected static string $resource = HookahBlockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
