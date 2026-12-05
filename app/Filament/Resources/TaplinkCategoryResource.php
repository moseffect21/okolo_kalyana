<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TaplinkCategoryResource\Pages;
use App\Filament\Resources\TaplinkCategoryResource\RelationManagers\TaplinksRelationManager;
use App\Models\TaplinkCategory;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TaplinkCategoryResource extends Resource
{
    protected static ?string $model = TaplinkCategory::class;

    protected static ?string $navigationIcon = 'heroicon-o-link';

    protected static ?string $navigationGroup = 'Сайт';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Таплинк';

    protected static ?string $modelLabel = 'категория таплинка';

    protected static ?string $pluralModelLabel = 'Таплинк';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')->label('Название')->required()->maxLength(191),
                Select::make('project')
                    ->label('Проект')
                    ->options(TaplinkCategory::PROJECTS)
                    ->default(TaplinkCategory::PROJECT_OKOLOKALYANA)
                    ->required(),
                TextInput::make('order')->label('Порядок')->numeric(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('order')
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('ID')->sortable(),
                Tables\Columns\TextColumn::make('name')->label('Название')->searchable(),
                Tables\Columns\TextColumn::make('project')
                    ->label('Проект')
                    ->formatStateUsing(fn ($state) => TaplinkCategory::PROJECTS[$state] ?? $state),
                Tables\Columns\TextColumn::make('order')->label('Порядок')->sortable(),
                Tables\Columns\TextColumn::make('links_count')->label('Ссылки')->counts('links'),
            ])
            ->filters([
                SelectFilter::make('project')
                    ->label('Проект')
                    ->options(TaplinkCategory::PROJECTS),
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

    public static function getRelations(): array
    {
        return [
            TaplinksRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTaplinkCategories::route('/'),
            'create' => Pages\CreateTaplinkCategory::route('/create'),
            'edit' => Pages\EditTaplinkCategory::route('/{record}/edit'),
        ];
    }
}
