<?php

namespace App\Filament\Support;

use App\Models\Brand;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class HookahCatalog
{
    public static function form(Form $form, string $folder, string $model, array $options = []): Form
    {
        $options = array_merge([
            'nameRequired' => false,
            'photoRequired' => false,
            'brand' => false,
            'description' => false,
            'content' => false,
            'video' => false,
            'rating' => false,
            'slugRequired' => true,
        ], $options);

        $schema = [
            Fields::name($options['nameRequired']),
            Fields::slug($model, $options['slugRequired']),
        ];

        $photo = VoyagerFile::image('photo', $folder)->label('Фото');
        if ($options['photoRequired']) {
            $photo->required();
        }
        $schema[] = $photo;

        if ($options['brand']) {
            $schema[] = Fields::options('brand_id', 'Бренд', Brand::class);
        }

        if ($options['rating']) {
            $schema[] = TextInput::make('manual_rating')
                ->label('Ручной рейтинг')
                ->numeric()
                ->minValue(0)
                ->maxValue(100);
        }

        if ($options['video']) {
            $schema[] = TextInput::make('video_url')
                ->label('Видео')
                ->maxLength(191)
                ->columnSpanFull();
        }

        if ($options['description']) {
            $schema[] = Fields::html('description', 'Описание');
        }

        if ($options['content']) {
            $schema[] = Fields::html('content', 'Содержание');
        }

        return $form->schema($schema)->columns(2);
    }

    public static function table(Table $table, bool $brand = false, bool $rating = false): Table
    {
        $columns = [
            Tables\Columns\TextColumn::make('id')
                ->label('ID')
                ->sortable(),
            Tables\Columns\TextColumn::make('name')
                ->label('Название')
                ->searchable()
                ->sortable(),
            Tables\Columns\TextColumn::make('slug')
                ->label('Slug')
                ->searchable()
                ->toggleable(),
            VoyagerFile::imageColumn('photo')->label('Фото'),
        ];

        if ($brand) {
            $columns[] = Tables\Columns\TextColumn::make('brand.name')
                ->label('Бренд')
                ->toggleable();
        }

        if ($rating) {
            $columns[] = Tables\Columns\TextColumn::make('manual_rating')
                ->label('Рейтинг')
                ->sortable()
                ->toggleable();
        }

        $columns[] = Tables\Columns\TextColumn::make('updated_at')
            ->label('Обновлено')
            ->dateTime()
            ->sortable()
            ->toggleable(isToggledHiddenByDefault: true);

        $table = $table->columns($columns);

        if ($brand) {
            $table->modifyQueryUsing(fn (Builder $query) => $query->with('brand'));
        }

        return $table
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
}
