<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TeamResource\Pages;
use App\Filament\Support\Fields;
use App\Filament\Support\VoyagerFile;
use App\Models\team;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TeamResource extends Resource
{
    protected static ?string $model = team::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'Контент';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'участник';

    protected static ?string $pluralModelLabel = 'Команда';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')->label('Имя')->required()->maxLength(191),
                TextInput::make('little_role')->label('Роль')->maxLength(191),
                TextInput::make('little_desc')->label('Кратко')->required()->maxLength(191)->columnSpanFull(),
                VoyagerFile::image('photo', 'teams')->label('Фото')->required()->columnSpanFull(),
                Fields::html('description', 'Описание', required: true),
                TextInput::make('vk_url')->label('VK')->maxLength(191),
                TextInput::make('inst_url')->label('Instagram')->maxLength(191),
                TextInput::make('tg_url')->label('Telegram')->maxLength(191),
                TextInput::make('youtube_url')->label('YouTube')->maxLength(191),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('ID')->sortable(),
                Tables\Columns\TextColumn::make('name')->label('Имя')->searchable(),
                Tables\Columns\TextColumn::make('little_role')->label('Роль'),
                VoyagerFile::imageColumn('photo')->label('Фото'),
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
            'index' => Pages\ListTeams::route('/'),
            'create' => Pages\CreateTeam::route('/create'),
            'edit' => Pages\EditTeam::route('/{record}/edit'),
        ];
    }
}
