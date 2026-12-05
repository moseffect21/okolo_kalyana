<?php

namespace App\Filament\Support;

use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\ImageColumn;
use Illuminate\Support\Str;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class VoyagerFile
{
    public static function directory(string $folder): string
    {
        return $folder.'/'.date('FY');
    }

    public static function image(string $column, string $folder): FileUpload
    {
        return FileUpload::make($column)
            ->disk('public')
            ->visibility('public')
            ->image()
            ->directory(fn () => self::directory($folder))
            ->getUploadedFileNameForStorageUsing(
                fn (TemporaryUploadedFile $file) => Str::random(20).'.'.strtolower($file->getClientOriginalExtension())
            )
            ->dehydrateStateUsing(fn ($state) => self::singleState($state));
    }

    public static function images(string $column, string $folder): FileUpload
    {
        return FileUpload::make($column)
            ->disk('public')
            ->visibility('public')
            ->image()
            ->multiple()
            ->directory(fn () => self::directory($folder))
            ->getUploadedFileNameForStorageUsing(
                fn (TemporaryUploadedFile $file) => Str::random(20).'.'.strtolower($file->getClientOriginalExtension())
            )
            ->formatStateUsing(fn ($state) => self::decodeList($state))
            ->dehydrateStateUsing(fn ($state) => self::encodeList($state));
    }

    public static function imageColumn(string $column): ImageColumn
    {
        return ImageColumn::make($column)
            ->disk('public')
            ->visibility('public');
    }

    public static function imagesColumn(string $column): ImageColumn
    {
        return ImageColumn::make($column)
            ->disk('public')
            ->visibility('public')
            ->getStateUsing(fn ($record) => self::decodeList($record->getRawOriginal($column)));
    }

    public static function singleState(mixed $state): ?string
    {
        if (is_array($state)) {
            $state = collect($state)->first(fn ($path) => is_string($path) && $path !== '');
        }

        return is_string($state) && $state !== '' ? $state : null;
    }

    public static function decodeList(mixed $state): array
    {
        if (is_array($state)) {
            return array_values(array_filter($state, fn ($path) => is_string($path) && $path !== ''));
        }

        if (! is_string($state) || $state === '') {
            return [];
        }

        $decoded = json_decode($state, true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return array_values(array_filter($decoded, fn ($path) => is_string($path) && $path !== ''));
        }

        return [$state];
    }

    public static function encodeList(mixed $state): ?string
    {
        if ($state === null || $state === '' || $state === []) {
            return null;
        }

        if (is_string($state)) {
            $decoded = json_decode($state, true);

            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return json_encode(array_values($decoded));
            }

            return json_encode([$state]);
        }

        $paths = array_values(array_filter((array) $state, fn ($path) => is_string($path) && $path !== ''));

        return $paths === [] ? null : json_encode($paths);
    }
}
