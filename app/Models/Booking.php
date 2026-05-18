<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'user_id',
        'event_id',
        'total_amount',
        'discount',
        'payment_method',
        'status',         // pending, paid, cancelled, refunded
        'paid_at',
        'note',
        'customer_name',
        'customer_email',
        'customer_phone',
    ];

    protected $casts = [
        'total_amount' => 'decimal:2',
        'discount' => 'decimal:2',
        'paid_at' => 'datetime',
    ];

    protected static function booted()
    {
        static::creating(function ($booking) {
            if (empty($booking->code)) {
                $booking->code = 'DV' . now()->format('ymd') . strtoupper(Str::random(6));
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function items()
    {
        return $this->hasMany(BookingItem::class);
    }

    public function getRouteKeyName(): string
    {
        return 'code';
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function canCancel(): bool
    {
        return $this->status === 'pending'
            && $this->event && $this->event->start_date->diffInHours(now()) > 24;
    }
}
