<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
    'user_id',
     'event_id',
        'booking_reference',
        'quantity',
        'total_amount',
        'status',
        'payment_status',
        'razorpay_order_id',
        'razorpay_payment_id',
        'razorpay_signature',
        'expires_at',
        'ticket_type_id',

        'total_amount_paise',
    ];


        public function user()
        {
            return $this->belongsTo(User::class);
        }

            public function event()
            {

                return $this->belongsTo(Event::class);
            }

            protected function casts(): array
            {
                return [
                    'expires_at' => 'datetime',

                    'total_amount' => 'decimal:2',  
                     'quantity' => 'integer',   
                    'total_amount_paise' => 'integer',   
                ];
            }

    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
    


    public function refunds()
    {
        return $this->hasMany(Refund::class);
    }
    public function ticketType()
    {
        return $this->belongsTo(TicketType::class);
    }


    
}