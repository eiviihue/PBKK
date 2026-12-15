<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
        'booking_code', 'user_id', 'event_id', 'booking_date',
        'attendee_name', 'attendee_email', 'attendee_phone',
        'subtotal', 'admin_fee', 'discount', 'total_amount', 'status', 'expired_at',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'datetime',
            'expired_at'   => 'datetime',
        ];
    }

    public function user() { return $this->belongsTo(User::class); }
    public function event() { return $this->belongsTo(Event::class); }
    public function items() { return $this->hasMany(BookingItem::class); }
    public function payments() { return $this->hasMany(Payment::class); }
    public function latestPayment() { return $this->hasOne(Payment::class)->latestOfMany(); }
    public function eTickets() { return $this->hasMany(ETicket::class); }
}
