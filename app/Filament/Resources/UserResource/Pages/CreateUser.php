<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected function handleRecordCreation(array $data): Model
    {
        $roleId = $data['role_id'] ?? null;
        unset($data['role_id']);

        $record = new User();
        $record->fill($data);
        $record->role_id = $roleId;
        $record->save();

        return $record;
    }
}
