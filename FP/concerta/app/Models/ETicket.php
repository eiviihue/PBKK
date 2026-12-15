<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class ETicket extends Model
{
    protected $table = 'e_tickets';
    protected $fillable = [
        'booking_item_id', 'booking_id', 'event_id', 'ticket_code',
        'attendee_name', 'attendee_email', 'qr_token', 'status', 'issued_at',
    ];
    protected function casts(): array { return ['issued_at' => 'datetime']; }
    public function bookingItem() { return $this->belongsTo(BookingItem::class); }
    public function booking() { return $this->belongsTo(Booking::class); }
    public function event() { return $this->belongsTo(Event::class); }
    public function checkIns() { return $this->hasMany(CheckIn::class, 'e_ticket_id'); }
}
