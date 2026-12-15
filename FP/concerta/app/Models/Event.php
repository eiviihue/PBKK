<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'organizer_id', 'category_id', 'event_name', 'slug', 'description',
        'poster', 'event_date', 'start_time', 'end_time', 'venue', 'address', 'is_popular', 'status',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'is_popular' => 'boolean',
        ];
    }

    public function category() { return $this->belongsTo(EventCategory::class, 'category_id'); }
    public function organizer() { return $this->belongsTo(User::class, 'organizer_id'); }
    public function ticketCategories() { return $this->hasMany(TicketCategory::class, 'event_id'); }
    public function bookings() { return $this->hasMany(Booking::class, 'event_id'); }

    public function getMinPriceAttribute(): int
    {
        return (int) ($this->ticketCategories->where('status', 'active')->min('price') ?? 0);
    }

    public function getTotalAvailableAttribute(): int
    {
        return (int) $this->ticketCategories->where('status', 'active')->sum(fn($t) => $t->available);
    }
}
