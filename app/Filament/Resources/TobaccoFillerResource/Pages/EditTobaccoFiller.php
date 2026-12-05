<?php

namespace App\Filament\Resources\TobaccoFillerResource\Pages;

use App\Filament\Resources\TobaccoFillerResource;
use Filament\Actions;

use Filament\Resources\Pages\EditRecord;

class EditTobaccoFiller extends EditRecord
{
    protected static string $resource = TobaccoFillerResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
