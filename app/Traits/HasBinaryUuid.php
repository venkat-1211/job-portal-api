<?php

declare(strict_types=1);

namespace App\Traits;

use Illuminate\Support\Str;

trait HasBinaryUuid
{
    /**
     * Boot the trait — auto-generate UUID on model creation.
     */
    public static function bootHasBinaryUuid(): void
    {
        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = hex2bin(str_replace('-', '', (string) Str::orderedUuid()));
            }
        });
    }

    /**
     * Get the UUID as a human-readable hex string.
     */
    public function getUuidStringAttribute(): string
    {
        if (is_null($this->uuid)) {
            return '';
        }
        $hex = bin2hex($this->uuid);
        return sprintf(
            '%s-%s-%s-%s-%s',
            substr($hex, 0, 8),
            substr($hex, 8, 4),
            substr($hex, 12, 4),
            substr($hex, 16, 4),
            substr($hex, 20, 12)
        );
    }

    /**
     * Find a model by its UUID string.
     */
    public static function findByUuid(string $uuid): ?static
    {
        $binary = hex2bin(str_replace('-', '', $uuid));
        return static::where('uuid', $binary)->first();
    }

    /**
     * Find a model by its UUID string or fail.
     */
    public static function findByUuidOrFail(string $uuid): static
    {
        $binary = hex2bin(str_replace('-', '', $uuid));
        return static::where('uuid', $binary)->firstOrFail();
    }
}
