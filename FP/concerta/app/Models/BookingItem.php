<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class BookingItem extends Model
{
    protected $fillable = ['booking_id', 'ticket_category_id', 'quantity', 'unit_price', 'subtotal'];
    public function booking() { return $this->belongsTo(Booking::class); }
    public function ticketCategory() { return $this->belongsTo(TicketCategory::class); }
    public function eTickets() { return $this->hasMany(ETicket::class); }
}
