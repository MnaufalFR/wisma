<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaction extends Model
{
    use HasFactory;

    public const STATUS_PENDING   = 'pending';
    public const STATUS_PAID      = 'paid';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';

    /** Status yang dihitung sebagai pendapatan. */
    public const STATUS_PENDAPATAN = [self::STATUS_PAID, self::STATUS_COMPLETED];

    protected $fillable = [
        'booking_id',
        'kode_transaksi',
        'user_id',
        'wisma_id',
        'check_in',
        'check_out',
        'jumlah_malam',
        'total_harga',
        'metode_pembayaran',
        'status',
    ];

    protected $casts = [
        'check_in'     => 'date',
        'check_out'    => 'date',
        'total_harga'  => 'integer',
        'jumlah_malam' => 'integer',
    ];

    public function booking() { return $this->belongsTo(Booking::class); }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function wisma(): BelongsTo
    {
        return $this->belongsTo(Wisma::class);
    }
}
