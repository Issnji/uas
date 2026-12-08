<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

// BAB 4 (Model), BAB 6 (format data), BAB 12 (slug SEO + galeri)
class Car extends Model
{
    public const TRANSMISI = ['Manual', 'Otomatis'];
    public const BAHAN_BAKAR = ['Bensin', 'Diesel', 'Hybrid', 'Listrik'];
    public const STATUS = ['tersedia', 'dipesan', 'terjual'];

    protected $fillable = [
        'brand_id', 'name', 'slug', 'year', 'price', 'mileage', 'transmission',
        'fuel', 'color', 'description', 'photo', 'status', 'listed_at',
    ];

    // BAB 6: kolom tanggal otomatis menjadi objek Carbon agar mudah diformat
    protected function casts(): array
    {
        return [
            'listed_at' => 'date',
            'price'     => 'integer',
        ];
    }

    // BAB 12: slug dibuat dari merek + nama + tahun, dan dijamin unik
    protected static function booted(): void
    {
        static::saving(function (Car $car) {
            if ($car->isDirty(['name', 'year', 'brand_id']) || empty($car->slug)) {
                $car->slug = static::buatSlugUnik($car);
            }
        });
    }

    public static function buatSlugUnik(Car $car): string
    {
        $merek = Brand::find($car->brand_id)?->name;
        $dasar = Str::slug(str_replace('.', '-', trim("$merek {$car->name} {$car->year}")));
        $slug = $dasar;
        $i = 2;

        while (static::where('slug', $slug)->where('id', '!=', $car->id ?? 0)->exists()) {
            $slug = $dasar.'-'.$i++;
        }

        return $slug;
    }

    // ===== Relasi =====
    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(CarPhoto::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    // ===== Query scope untuk fitur pencarian (BAB 6) =====
    public function scopeCari(Builder $query, ?string $kata): Builder
    {
        if (! $kata) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($kata) {
            $q->where('name', 'like', "%{$kata}%")
                ->orWhereHas('brand', fn (Builder $b) => $b->where('name', 'like', "%{$kata}%"));
        });
    }

    // ===== Accessor =====
    public function getPhotoUrlAttribute(): string
    {
        return $this->photo
            ? asset('storage/'.$this->photo)
            : 'https://placehold.co/600x400?text=Belum+ada+foto';
    }

    public function getNamaLengkapAttribute(): string
    {
        return trim(($this->brand?->name ?? '').' '.$this->name);
    }

    public function isTersedia(): bool
    {
        return $this->status === 'tersedia';
    }

    // BAB 12: Route model binding memakai slug, bukan id
    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
