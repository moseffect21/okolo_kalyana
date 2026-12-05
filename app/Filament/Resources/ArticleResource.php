<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ArticleResource\Pages;
use App\Filament\Support\Fields;
use App\Filament\Support\VoyagerFile;
use App\Models\articles;
use App\Models\CategorMain;
use App\Models\partners;
use App\Models\User;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ArticleResource extends Resource
{
    protected static ?string $model = articles::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'Контент';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'статья';

    protected static ?string $pluralModelLabel = 'Статьи';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('title')
                    ->label('Заголовок')
                    ->required()
                    ->maxLength(191)
                    ->live(onBlur: true)
                    ->afterStateUpdated(function ($state, callable $set, callable $get) {
                        if (filled($get('slug'))) {
                            return;
                        }

                        $set('slug', \Illuminate\Support\Str::slug((string) $state));
                    }),
                Fields::slug(articles::class, required: false),
                TextInput::make('preview_text')
                    ->label('Превью')
                    ->required()
                    ->maxLength(191)
                    ->columnSpanFull(),
                VoyagerFile::image('preview_img', 'articles')
                    ->label('Превью-картинка')
                    ->required()
                    ->columnSpanFull(),
                Fields::html('description', 'Описание', required: true),
                Fields::html('content', 'Содержание', required: true),
                Select::make('type')
                    ->label('Тип')
                    ->options([
                        'article' => 'Статья',
                        'video' => 'Видео',
                    ])
                    ->required(),
                TextInput::make('url')
                    ->label('Ссылка')
                    ->required()
                    ->maxLength(191),
                Fields::options('id_categories', 'Категория', CategorMain::class, required: true),
                Fields::options('authors_id', 'Автор', User::class),
                Fields::options('partner_id', 'Партнёр', partners::class),
                Toggle::make('show_main')->label('На главной')->default(false),
                Toggle::make('visible')->label('Видимость')->default(true),
                Section::make('SEO')
                    ->schema([
                        TextInput::make('seo_title')->label('SEO title')->maxLength(191),
                        TextInput::make('seo_description')->label('SEO description')->maxLength(191),
                        TextInput::make('seo_keywords')->label('SEO keywords')->maxLength(191),
                    ])
                    ->columns(1)
                    ->collapsed()
                    ->columnSpanFull(),
                Section::make('Статистика')
                    ->schema([
                        TextInput::make('view_count')->label('Просмотры')->numeric()->required()->default(0),
                        TextInput::make('count_like')->label('Лайки')->numeric()->required()->default(0),
                    ])
                    ->columns(2)
                    ->collapsed()
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['category', 'author']))
            ->columns([
                Tables\Columns\TextColumn::make('id')->label('ID')->sortable(),
                Tables\Columns\TextColumn::make('title')->label('Заголовок')->searchable()->limit(40),
                Tables\Columns\TextColumn::make('slug')->label('Slug')->searchable()->toggleable(),
                Tables\Columns\TextColumn::make('type')->label('Тип'),
                Tables\Columns\TextColumn::make('category.name')->label('Категория'),
                Tables\Columns\TextColumn::make('author.name')->label('Автор'),
                VoyagerFile::imageColumn('preview_img')->label('Превью'),
                Tables\Columns\IconColumn::make('show_main')->label('На главной')->boolean(),
                Tables\Columns\IconColumn::make('visible')->label('Видимость')->boolean(),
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
            'index' => Pages\ListArticles::route('/'),
            'create' => Pages\CreateArticle::route('/create'),
            'edit' => Pages\EditArticle::route('/{record}/edit'),
        ];
    }
}
