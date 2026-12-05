<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TobaccoResource\Pages;
use App\Filament\Support\HookahCatalog;
use App\Models\Tobacco;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;

class TobaccoResource extends Resource
{
    protected static ?string $model = Tobacco::class;

    protected static ?string $navigationIcon = 'heroicon-o-fire';

    protected static ?string $navigationGroup = 'Кальянная';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'табак';

    protected static ?string $pluralModelLabel = 'Табаки';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return HookahCatalog::form($form, 'tobaccos', Tobacco::class, [
            'nameRequired' => true,
            'brand' => true,
            'rating' => true,
        ]);
    }

    public static function table(Table $table): Table
    {
        return HookahCatalog::table($table, brand: true, rating: true);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTobaccos::route('/'),
            'create' => Pages\CreateTobacco::route('/create'),
            'edit' => Pages\EditTobacco::route('/{record}/edit'),
        ];
    }
}
