<?php

namespace App\Models;

use App\Casts\UserPassword;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, SoftDeletes;

    protected $fillable = ['fio', 'name', 'email', 'password', 'gender_id', 'birthday'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['password' => UserPassword::class, 'email_verified_at' => 'datetime', 'birthday' => 'date'];
    }

    protected function name(): Attribute
    {
        // Keep the existing admin views and integrations compatible with the renamed field.
        return Attribute::make(get: fn () => $this->fio, set: fn ($value) => ['fio' => $value]);
    }

    protected static function booted(): void
    {
        static::deleting(fn (User $user) => $user->tokens()->delete());
    }

    public function gender(): BelongsTo
    {
        return $this->belongsTo(Gender::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }
}
