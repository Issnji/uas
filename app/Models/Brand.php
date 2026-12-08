<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

// BAB 4 (Eloquent Model)
class Brand extends Model
{
    protected $fillable = ['name', 'slug'];

    // Slug dibuat otomatis dari nama setiap kali data disimpan
    protected static function booted(): void
    {
        static::saving(function (Brand $brand) {
            $brand->slug = Str::slug($brand->name);
        });
    }

    // Satu merek punya banyak mobil (one-to-many)
    public function cars(): HasMany
    {
        return $this->hasMany(Car::class);
    }
}
