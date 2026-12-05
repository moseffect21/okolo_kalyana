<?php

namespace App\Filament\Resources\BowlResource\Pages;

use App\Filament\Resources\BowlResource;
use Filament\Actions;

use Filament\Resources\Pages\EditRecord;

class EditBowl extends EditRecord
{
    protected static string $resource = BowlResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
