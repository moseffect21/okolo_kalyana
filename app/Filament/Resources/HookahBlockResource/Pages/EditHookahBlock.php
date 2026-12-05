<?php

namespace App\Filament\Resources\HookahBlockResource\Pages;

use App\Filament\Resources\HookahBlockResource;
use Filament\Actions;

use Filament\Resources\Pages\EditRecord;

class EditHookahBlock extends EditRecord
{
    protected static string $resource = HookahBlockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
