<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class CategoryFilm extends Pivot
{
    protected $table = 'category_films';

    public $incrementing = true;

    public $timestamps = false;

    protected $fillable = ['category_id', 'film_id'];

    public function film(): BelongsTo
    {
        return $this->belongsTo(Film::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
