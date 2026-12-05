<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MixResource\Pages;
use App\Filament\Support\Fields;
use App\Models\Bowls;
use App\Models\Mixes;
use App\Models\Tobacco;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MixResource extends Resource
{
    protected static ?string $model = Mixes::class;

    protected static ?string $navigationIcon = 'heroicon-o-swatch';

    protected static ?string $navigationGroup = 'Кальянная';

    protected static ?int $navigationSort = 8;

    protected static ?string $modelLabel = 'микс';

    protected static ?string $pluralModelLabel = 'Миксы';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Fields::name(),
                Fields::slug(Mixes::class),
                Fields::options('tobacco_id', 'Табак', Tobacco::class, required: true),
                Fields::options('bowl_id', 'Чаша', Bowls::class, required: true),
                Textarea::make('links')
                    ->label('Ссылки')
                    ->required()
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['tobacco', 'bowl']))
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('ID')->sortable(),
                Tables\Columns\TextColumn::make('name')->label('Название')->searchable(),
                Tables\Columns\TextColumn::make('slug')->label('Slug')->searchable(),
                Tables\Columns\TextColumn::make('tobacco.name')->label('Табак'),
                Tables\Columns\TextColumn::make('bowl.name')->label('Чаша'),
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
            'index' => Pages\ListMixes::route('/'),
            'create' => Pages\CreateMix::route('/create'),
            'edit' => Pages\EditMix::route('/{record}/edit'),
        ];
    }
}
