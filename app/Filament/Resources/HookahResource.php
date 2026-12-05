<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HookahResource\Pages;
use App\Filament\Support\HookahCatalog;
use App\Models\Hookah;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;

class HookahResource extends Resource
{
    protected static ?string $model = Hookah::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?string $navigationGroup = 'Кальянная';

    protected static ?int $navigationSort = 4;

    protected static ?string $modelLabel = 'кальян';

    protected static ?string $pluralModelLabel = 'Кальяны';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return HookahCatalog::form($form, 'hookahs', Hookah::class, [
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
            'index' => Pages\ListHookahs::route('/'),
            'create' => Pages\CreateHookah::route('/create'),
            'edit' => Pages\EditHookah::route('/{record}/edit'),
        ];
    }
}
