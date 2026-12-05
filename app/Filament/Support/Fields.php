<?php

namespace App\Filament\Support;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Fields
{
    public static function name(bool $required = false): TextInput
    {
        $field = TextInput::make('name')
            ->label('Название')
            ->maxLength(191)
            ->live(onBlur: true)
            ->afterStateUpdated(function ($state, callable $set, callable $get) {
                if (filled($get('slug'))) {
                    return;
                }

                $set('slug', Str::slug((string) $state));
            });

        if ($required) {
            $field->required();
        }

        return $field;
    }

    public static function slug(string $model, bool $required = true, bool $unique = true): TextInput
    {
        $field = TextInput::make('slug')
            ->label('Slug')
            ->maxLength(191);

        if ($required) {
            $field->required();
        }

        if ($unique) {
            $field->unique($model, 'slug', ignoreRecord: true);
        }

        return $field;
    }

    public static function html(string $name, string $label, bool $required = false): RichEditor
    {
        $field = RichEditor::make($name)
            ->label($label)
            ->disableToolbarButtons(['attachFiles'])
            ->columnSpanFull();

        if ($required) {
            $field->required();
        }

        return $field;
    }

    public static function options(string $column, string $label, string $model, string $title = 'name', bool $required = false): Select
    {
        $field = Select::make($column)
            ->label($label)
            ->options(fn () => $model::query()->orderBy($title)->pluck($title, 'id'))
            ->searchable()
            ->preload();

        if ($required) {
            $field->required();
        }

        return $field;
    }

    public static function parent(string $model): Select
    {
        return Select::make('parent')
            ->label('Родитель')
            ->options(function (?Model $record) use ($model) {
                $query = $model::query()->orderBy('name');

                if ($record) {
                    $query->whereKeyNot($record->getKey());
                }

                return [0 => 'Нет'] + $query->pluck('name', 'id')->all();
            })
            ->searchable()
            ->default(0)
            ->required();
    }
}
