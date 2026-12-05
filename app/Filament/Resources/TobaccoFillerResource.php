<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TobaccoFillerResource\Pages;
use App\Filament\Support\Fields;
use App\Filament\Support\VoyagerFile;
use App\Models\Bowls;
use App\Models\Brand;
use App\Models\Coals;
use App\Models\CoalsPlacement;
use App\Models\Hookah;
use App\Models\HookahBlock;
use App\Models\Tobacco;
use App\Models\TobaccoFiller;
use App\Models\User;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class TobaccoFillerResource extends Resource
{
    protected static ?string $model = TobaccoFiller::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'Кальянная';

    protected static ?int $navigationSort = 9;

    protected static ?string $modelLabel = 'забивка';

    protected static ?string $pluralModelLabel = 'Забивки';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Fields::name(),
                Fields::slug(TobaccoFiller::class),
                Fields::options('brand_id', 'Бренд', Brand::class),
                Fields::options('tobacco_id', 'Табак', Tobacco::class),
                TextInput::make('tobacco_line')->label('Линейка')->maxLength(191),
                TextInput::make('aroma')->label('Аромат')->maxLength(191),
                Fields::options('bowl_id', 'Чаша', Bowls::class),
                TextInput::make('gram')->label('Граммы')->maxLength(191),
                Fields::options('hookah_block_id', 'Колпак', HookahBlock::class),
                Fields::options('coal_id', 'Уголь', Coals::class),
                Fields::options('coal_placement_id', 'Расстановка углей', CoalsPlacement::class),
                Fields::options('hookah_id', 'Кальян', Hookah::class),
                Fields::options('smoker_id', 'Прокурщик', User::class)
                    ->options(fn () => User::query()->where('role_id', 1)->orderBy('name')->pluck('name', 'id')),
                TextInput::make('warming_time')->label('Время прогрева')->maxLength(191),
                Section::make('Оценки')
                    ->schema([
                        TextInput::make('aroma_rating')->label('Аромат')->numeric(),
                        TextInput::make('subjective_rating')->label('Субъективная')->numeric(),
                        TextInput::make('objective_rating')->label('Объективная')->numeric(),
                        TextInput::make('users_rating')->label('Пользователи')->numeric(),
                    ])
                    ->columns(4)
                    ->columnSpanFull(),
                VoyagerFile::image('photo', 'tobacco_fillers')->label('Фото')->columnSpanFull(),
                TextInput::make('video_url')->label('Видео')->maxLength(191)->columnSpanFull(),
                TextInput::make('alternative_video_url')->label('Альтернативное видео')->maxLength(191)->columnSpanFull(),
                Fields::html('description', 'Описание'),
                Fields::html('content', 'Содержание'),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['brand', 'tobacco', 'smoker']))
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('ID')->sortable(),
                Tables\Columns\TextColumn::make('name')->label('Название')->searchable(),
                Tables\Columns\TextColumn::make('slug')->label('Slug')->searchable()->toggleable(),
                Tables\Columns\TextColumn::make('brand.name')->label('Бренд'),
                Tables\Columns\TextColumn::make('tobacco.name')->label('Табак'),
                Tables\Columns\TextColumn::make('smoker.name')->label('Прокурщик'),
                VoyagerFile::imageColumn('photo')->label('Фото'),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Обновлено')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
            'index' => Pages\ListTobaccoFillers::route('/'),
            'create' => Pages\CreateTobaccoFiller::route('/create'),
            'edit' => Pages\EditTobaccoFiller::route('/{record}/edit'),
        ];
    }
}
