<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Booking extends Model
{
    public const BANKS = [
        'bca'     => ['BCA', '8801'],
        'bni'     => ['BNI', '8808'],
        'bri'     => ['BRI', '8810'],
        'mandiri' => ['Mandiri', '8902'],
    ];

    protected $guarded = [];

    protected $casts = [
        'check_in'  => 'date',
        'check_out' => 'date',
        'paid_at'   => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function ($b) {
            if (!$b->code) {
                $b->code = 'WPK-' . strtoupper(Str::random(6));
            }
            if (!$b->total) {
                $b->total = $b->total_price ?? 0;
            }
            if (!$b->rooms) {
                $b->rooms = $b->rooms_count ?? 1;
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function vaNumber(string $bank): string
    {
        $prefix = self::BANKS[$bank][1] ?? '8800';

        return $prefix . str_pad((string) $this->id, 10, '0', STR_PAD_LEFT);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function wisma()
    {
        return $this->belongsTo(Wisma::class);
    }

    public function roomType()
    {
        return $this->belongsTo(RoomType::class);
    }

    public function transaction()
    {
        return $this->hasOne(Transaction::class);
    }

    public function getIsPaidAttribute(): bool
    {
        return in_array($this->status, ['paid', 'confirmed']) || $this->payment_status === 'paid';
    }

    public function getNightsAttribute(): int
    {
        return $this->check_in->diffInDays($this->check_out);
    }
}