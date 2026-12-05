<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CoalResource\Pages;
use App\Filament\Support\HookahCatalog;
use App\Models\Coals;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;

class CoalResource extends Resource
{
    protected static ?string $model = Coals::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationGroup = 'Кальянная';

    protected static ?int $navigationSort = 6;

    protected static ?string $modelLabel = 'уголь';

    protected static ?string $pluralModelLabel = 'Угли';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return HookahCatalog::form($form, 'coals', Coals::class, [
            'brand' => true,
            'description' => true,
            'content' => true,
            'video' => true,
        ]);
    }

    public static function table(Table $table): Table
    {
        return HookahCatalog::table($table, brand: true);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCoals::route('/'),
            'create' => Pages\CreateCoal::route('/create'),
            'edit' => Pages\EditCoal::route('/{record}/edit'),
        ];
    }
}
