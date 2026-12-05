<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BrandResource\Pages;
use App\Filament\Support\HookahCatalog;
use App\Models\Brand;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;

class BrandResource extends Resource
{
    protected static ?string $model = Brand::class;

    protected static ?string $navigationIcon = 'heroicon-o-bookmark';

    protected static ?string $navigationGroup = 'Кальянная';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'бренд';

    protected static ?string $pluralModelLabel = 'Бренды';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return HookahCatalog::form($form, 'brands', Brand::class, [
            'description' => true,
            'content' => true,
            'video' => true,
        ]);
    }

    public static function table(Table $table): Table
    {
        return HookahCatalog::table($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBrands::route('/'),
            'create' => Pages\CreateBrand::route('/create'),
            'edit' => Pages\EditBrand::route('/{record}/edit'),
        ];
    }
}
