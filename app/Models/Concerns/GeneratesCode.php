<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;

/**
 * Mengisi primary key string (mis. BRG-0001) otomatis bila dikosongkan.
 * Model wajib mendefinisikan konstanta CODE_PREFIX.
 */
trait GeneratesCode
{
    protected static function bootGeneratesCode(): void
    {
        static::creating(function (Model $model) {
            $key = $model->getKeyName();

            if (blank($model->getAttribute($key))) {
                $model->setAttribute($key, static::nextCode());
            }
        });
    }

    public static function nextCode(): string
    {
        $key = (new static)->getKeyName();
        $prefix = static::CODE_PREFIX;

        $last = static::query()->where($key, 'like', $prefix.'%')->orderByDesc($key)->value($key);
        $next = $last ? ((int) substr($last, strlen($prefix))) + 1 : 1;

        do {
            $code = $prefix.str_pad((string) $next++, 4, '0', STR_PAD_LEFT);
        } while (static::query()->whereKey($code)->exists());

        return $code;
    }
}
