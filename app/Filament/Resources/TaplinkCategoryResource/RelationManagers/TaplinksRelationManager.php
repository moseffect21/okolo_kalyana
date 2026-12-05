<?php

namespace App\Filament\Resources\TaplinkCategoryResource\RelationManagers;

use App\Filament\Support\VoyagerFile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class TaplinksRelationManager extends RelationManager
{
    protected static string $relationship = 'links';

    protected static ?string $title = 'Ссылки';

    protected static ?string $modelLabel = 'ссылка';

    protected static ?string $pluralModelLabel = 'Ссылки';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Название')
                    ->required()
                    ->maxLength(191),
                Forms\Components\TextInput::make('url')
                    ->label('Ссылка')
                    ->maxLength(191),
                Forms\Components\Select::make('type')
                    ->label('Тип')
                    ->required()
                    ->options(self::types()),
                VoyagerFile::image('image', 'taplinks')->label('Картинка'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Название')->searchable(),
                Tables\Columns\TextColumn::make('type')
                    ->label('Тип')
                    ->formatStateUsing(fn ($state) => self::types()[$state] ?? $state),
                Tables\Columns\TextColumn::make('url')->label('Ссылка')->limit(40),
                VoyagerFile::imageColumn('image')->label('Картинка'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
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

    public static function types(): array
    {
        return [
            'partner' => 'Партнёр',
            'telegram' => 'Telegram',
            'youtube' => 'YouTube',
            'twitch' => 'Twitch',
            'vk' => 'VK',
            'instagram' => 'Instagram',
            'donationalert' => 'DonationAlerts',
            'ozon' => 'Ozon',
            'wildberries' => 'Wildberries',
            'browser' => 'Сайт',
        ];
    }
}
