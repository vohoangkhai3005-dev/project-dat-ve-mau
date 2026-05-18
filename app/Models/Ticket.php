<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'type',          // VIP, Standard, Economy
        'name',
        'description',
        'price',
        'quantity',
        'sold',
        'color',
    ];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function bookingItems()
    {
        return $this->hasMany(BookingItem::class);
    }

    public function available(): int
    {
        return max(0, $this->quantity - $this->sold);
    }

    public function isAvailable(int $qty = 1): bool
    {
        return $this->available() >= $qty;
    }
}
