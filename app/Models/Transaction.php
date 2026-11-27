<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_transaksi',
        'nama_pelanggan',
        'no_hp',
        'service_id',
        'berat_kg',
        'total_biaya',
        'status',
        'status_pembayaran',
        'user_id',
        'catatan',
    ];

    protected $casts = [
        'berat_kg' => 'float',
        'total_biaya' => 'float',
    ];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
