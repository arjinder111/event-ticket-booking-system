<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Event extends Model
{
     use HasFactory;
    protected $fillable = [
        'title',
            'slug',
            'category',
            'description',
            'venue',
            'city',
            'event_date',
            'image',
            'price',
            'total_tickets',
            'available_tickets',

        'status',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'datetime',
            'price' => 'decimal:2',
             
            'total_tickets' => 'integer',
            'available_tickets' => 'integer',
        ];
    }
       public function bookings()
    {
        return $this->hasMany(\App\Models\Booking::class);
    }
    
    public function ticketTypes()
    {
        return $this->hasMany(TicketType::class);
    }
}
