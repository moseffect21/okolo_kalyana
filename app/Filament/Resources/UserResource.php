<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Support\VoyagerFile;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;
use TCG\Voyager\Models\Role;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'Сайт';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'пользователь';

    protected static ?string $pluralModelLabel = 'Пользователи';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')->label('Имя')->required()->maxLength(191),
                TextInput::make('nickname')->label('Ник')->required()->maxLength(191),
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->maxLength(191)
                    ->unique(ignoreRecord: true),
                Select::make('role_id')
                    ->label('Роль')
                    ->options(fn () => Role::query()->orderBy('id')->pluck('display_name', 'id'))
                    ->required(),
                VoyagerFile::image('avatar', 'users')
                    ->label('Аватар')
                    ->formatStateUsing(function ($state) {
                        if (! is_string($state) || $state === '') {
                            return null;
                        }

                        if (str_starts_with($state, 'http://') || str_starts_with($state, 'https://')) {
                            return null;
                        }

                        return $state;
                    })
                    ->dehydrateStateUsing(function ($state, ?User $record) {
                        $state = VoyagerFile::singleState($state);
                        $original = $record?->getRawOriginal('avatar');

                        if ($state === null && is_string($original) && (str_starts_with($original, 'http://') || str_starts_with($original, 'https://'))) {
                            return $original;
                        }

                        return $state;
                    }),
                TextInput::make('password')
                    ->label('Пароль')
                    ->password()
                    ->revealable()
                    ->dehydrated(fn ($state) => filled($state))
                    ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                    ->required(fn (string $operation): bool => $operation === 'create')
                    ->maxLength(191)
                    ->helperText('В списке пароль не показывается. При редактировании оставьте поле пустым, чтобы не менять его.'),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('role'))
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('ID')->sortable(),
                Tables\Columns\TextColumn::make('name')->label('Имя')->searchable(),
                Tables\Columns\TextColumn::make('nickname')->label('Ник')->searchable(),
                Tables\Columns\TextColumn::make('email')->label('Email')->searchable(),
                Tables\Columns\TextColumn::make('role.display_name')->label('Роль'),
                VoyagerFile::imageColumn('avatar')->label('Аватар'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
