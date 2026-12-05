<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CategorMainResource\Pages;
use App\Filament\Support\Fields;
use App\Models\CategorMain;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CategorMainResource extends Resource
{
    protected static ?string $model = CategorMain::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder';

    protected static ?string $navigationGroup = 'Контент';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Категории контента';

    protected static ?string $modelLabel = 'категория контента';

    protected static ?string $pluralModelLabel = 'Категории контента';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Fields::name(required: true),
                Fields::slug(CategorMain::class, unique: false),
                Fields::parent(CategorMain::class),
                Toggle::make('visible')->label('Видимость')->default(true),
                Section::make('SEO')
                    ->schema([
                        TextInput::make('seo_title')->label('SEO title')->maxLength(191),
                        TextInput::make('seo_description')->label('SEO description')->maxLength(191),
                        TextInput::make('seo_keywords')->label('SEO keywords')->maxLength(191),
                    ])
                    ->collapsed()
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('ID')->sortable(),
                Tables\Columns\TextColumn::make('name')->label('Название')->searchable(),
                Tables\Columns\TextColumn::make('slug')->label('Slug')->searchable(),
                Tables\Columns\TextColumn::make('parent')->label('Родитель'),
                Tables\Columns\IconColumn::make('visible')->label('Видимость')->boolean(),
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
            'index' => Pages\ListCategorMains::route('/'),
            'create' => Pages\CreateCategorMain::route('/create'),
            'edit' => Pages\EditCategorMain::route('/{record}/edit'),
        ];
    }
}
