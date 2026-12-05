<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BowlResource\Pages;
use App\Filament\Support\HookahCatalog;
use App\Models\Bowls;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;

class BowlResource extends Resource
{
    protected static ?string $model = Bowls::class;

    protected static ?string $navigationIcon = 'heroicon-o-beaker';

    protected static ?string $navigationGroup = 'Кальянная';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'чаша';

    protected static ?string $pluralModelLabel = 'Чаши';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return HookahCatalog::form($form, 'bowls', Bowls::class, [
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
            'index' => Pages\ListBowls::route('/'),
            'create' => Pages\CreateBowl::route('/create'),
            'edit' => Pages\EditBowl::route('/{record}/edit'),
        ];
    }
}
