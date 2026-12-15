<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TicketCategory extends Model
{
    protected $fillable = [
        'event_id', 'ticket_name', 'price', 'quota', 'reserved_qty', 'sold_qty',
        'max_per_order', 'sale_start', 'sale_end', 'status',
    ];

    public function event() { return $this->belongsTo(Event::class); }

    public function getAvailableAttribute(): int
    {
        return max(0, (int) $this->quota - (int) $this->reserved_qty - (int) $this->sold_qty);
    }
}
