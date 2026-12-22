<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TicketType extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'name',
        'price_paise',
        'total_quantity',
        'available_quantity',
        'max_per_order',
    ];

    protected function casts(): array
    {
        return [
            'price_paise' => 'integer',
            'total_quantity' => 'integer',
            'available_quantity' => 'integer',
            'max_per_order' => 'integer',
        ];
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }


    
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
