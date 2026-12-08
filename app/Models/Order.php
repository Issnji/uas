<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// BAB 11: satu mobil bisa dipesan oleh banyak buyer (relasi one-to-many)
class Order extends Model
{
    public const STATUS = ['Pending', 'Accepted', 'Rejected'];

    protected $fillable = ['user_id', 'car_id', 'phone', 'note', 'document', 'status'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function car(): BelongsTo
    {
        return $this->belongsTo(Car::class);
    }

    // Warna badge Bootstrap sesuai status
    public function getWarnaStatusAttribute(): string
    {
        return match ($this->status) {
            'Accepted' => 'success',
            'Rejected' => 'danger',
            default    => 'warning',
        };
    }

    public function getStatusIndoAttribute(): string
    {
        return match ($this->status) {
            'Accepted' => 'Diterima',
            'Rejected' => 'Ditolak',
            default    => 'Menunggu',
        };
    }
}
