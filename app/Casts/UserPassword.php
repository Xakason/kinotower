<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;

class UserPassword implements CastsAttributes
{
    public function get(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        return $value;
    }

    public function set(Model $model, string $key, mixed $value, array $attributes): mixed
    {
        return Hash::isHashed($value) ? $value : self::hashPlaintext($value);
    }

    public static function hashPlaintext(#[\SensitiveParameter] string $password): string
    {
        // Bcrypt cannot represent the specification's long passwords without truncation.
        return strlen($password) > 72 || str_contains($password, "\0")
            ? Hash::driver('argon2id')->make($password)
            : Hash::make($password);
    }
}
