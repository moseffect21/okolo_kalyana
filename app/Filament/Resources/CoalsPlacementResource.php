<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CoalsPlacementResource\Pages;
use App\Filament\Support\HookahCatalog;
use App\Models\CoalsPlacement;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;

class CoalsPlacementResource extends Resource
{
    protected static ?string $model = CoalsPlacement::class;

    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';

    protected static ?string $navigationGroup = 'Кальянная';

    protected static ?int $navigationSort = 7;

    protected static ?string $modelLabel = 'расстановка углей';

    protected static ?string $pluralModelLabel = 'Расстановки углей';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return HookahCatalog::form($form, 'coals_placements', CoalsPlacement::class, [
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
            'index' => Pages\ListCoalsPlacements::route('/'),
            'create' => Pages\CreateCoalsPlacement::route('/create'),
            'edit' => Pages\EditCoalsPlacement::route('/{record}/edit'),
        ];
    }
}
