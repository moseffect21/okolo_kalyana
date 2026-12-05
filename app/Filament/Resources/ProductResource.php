<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Support\Fields;
use App\Filament\Support\VoyagerFile;
use App\Models\product_categories;
use App\Models\products;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class ProductResource extends Resource
{
    protected static ?string $model = products::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?string $navigationGroup = 'Магазин';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'товар';

    protected static ?string $pluralModelLabel = 'Товары';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->label('Название')
                    ->required()
                    ->maxLength(191)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        if (filled($get('slug'))) {
                            return;
                        }

                        $set('slug', Str::slug((string) $state));
                    }),
                Fields::slug(products::class, unique: false),
                TextInput::make('price')->label('Цена')->maxLength(191),
                Fields::options('categ_id', 'Категория', product_categories::class),
                Textarea::make('description')->label('Описание')->columnSpanFull(),
                Fields::html('content', 'Содержание'),
                Textarea::make('attributes')->label('Атрибуты')->columnSpanFull(),
                VoyagerFile::images('images', 'products')->label('Картинки')->columnSpanFull(),
                Section::make('Площадки')
                    ->schema([
                        TextInput::make('ozon_link')->label('Ozon')->maxLength(191),
                        TextInput::make('ozon_price')->label('Цена Ozon')->maxLength(191),
                        TextInput::make('wb_link')->label('Wildberries')->maxLength(191),
                        TextInput::make('wb_price')->label('Цена Wildberries')->maxLength(191),
                        TextInput::make('tg_link')->label('Telegram')->maxLength(191),
                        TextInput::make('youtube_link')->label('YouTube')->maxLength(191),
                        TextInput::make('twitch_link')->label('Twitch')->maxLength(191),
                        TextInput::make('same_link')->label('Same')->maxLength(191),
                        TextInput::make('insta_link')->label('Instagram')->maxLength(191),
                        TextInput::make('vk_link')->label('VK')->maxLength(191),
                    ])
                    ->columns(2)
                    ->collapsed()
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('category'))
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('ID')->sortable(),
                Tables\Columns\TextColumn::make('name')->label('Название')->searchable(),
                Tables\Columns\TextColumn::make('slug')->label('Slug')->searchable()->toggleable(),
                Tables\Columns\TextColumn::make('price')->label('Цена'),
                Tables\Columns\TextColumn::make('category.name')->label('Категория'),
                VoyagerFile::imagesColumn('images')->label('Картинки')->stacked()->limit(3),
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
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
