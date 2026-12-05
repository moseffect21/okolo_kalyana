<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HookahBlockResource\Pages;
use App\Filament\Support\HookahCatalog;
use App\Models\HookahBlock;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;

class HookahBlockResource extends Resource
{
    protected static ?string $model = HookahBlock::class;

    protected static ?string $navigationIcon = 'heroicon-o-square-3-stack-3d';

    protected static ?string $navigationGroup = 'Кальянная';

    protected static ?int $navigationSort = 5;

    protected static ?string $modelLabel = 'колпак';

    protected static ?string $pluralModelLabel = 'Колпаки';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return HookahCatalog::form($form, 'hookah_blocks', HookahBlock::class, [
            'brand' => true,
            'description' => true,
            'content' => true,
            'video' => true,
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
            'index' => Pages\ListHookahBlocks::route('/'),
            'create' => Pages\CreateHookahBlock::route('/create'),
            'edit' => Pages\EditHookahBlock::route('/{record}/edit'),
        ];
    }
}
