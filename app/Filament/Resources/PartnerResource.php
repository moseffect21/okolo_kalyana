<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PartnerResource\Pages;
use App\Filament\Support\Fields;
use App\Filament\Support\VoyagerFile;
use App\Models\Brand;
use App\Models\partners;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class PartnerResource extends Resource
{
    protected static ?string $model = partners::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';

    protected static ?string $navigationGroup = 'Контент';

    protected static ?int $navigationSort = 4;

    protected static ?string $modelLabel = 'партнёр';

    protected static ?string $pluralModelLabel = 'Партнёры';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Fields::name(required: true),
                Fields::slug(partners::class, required: false),
                Select::make('project')
                    ->label('Проект')
                    ->options(partners::PROJECTS)
                    ->default(partners::PROJECT_OKOLOKALYANA)
                    ->required(),
                TextInput::make('url')
                    ->label('Внешняя ссылка')
                    ->maxLength(191)
                    ->nullable(),
                TextInput::make('short_desc')->label('Кратко')->required()->maxLength(191)->columnSpanFull(),
                VoyagerFile::image('photo', 'partners')->label('Фото')->required()->columnSpanFull(),
                Fields::html('description', 'Описание', required: true),
                Fields::options('brand_id', 'Бренд', Brand::class),
                Toggle::make('show_main')->label('На главной')->default(false),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('brand'))
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('ID')->sortable(),
                Tables\Columns\TextColumn::make('name')->label('Название')->searchable(),
                Tables\Columns\TextColumn::make('project')
                    ->label('Проект')
                    ->formatStateUsing(fn ($state) => partners::PROJECTS[$state] ?? $state),
                Tables\Columns\TextColumn::make('url')->label('Внешняя ссылка'),
                Tables\Columns\TextColumn::make('slug')->label('Slug')->searchable()->toggleable(),
                Tables\Columns\TextColumn::make('brand.name')->label('Бренд'),
                VoyagerFile::imageColumn('photo')->label('Фото'),
                Tables\Columns\IconColumn::make('show_main')->label('На главной')->boolean(),
            ])
            ->filters([
                SelectFilter::make('project')
                    ->label('Проект')
                    ->options(partners::PROJECTS),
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
            'index' => Pages\ListPartners::route('/'),
            'create' => Pages\CreatePartner::route('/create'),
            'edit' => Pages\EditPartner::route('/{record}/edit'),
        ];
    }
}
