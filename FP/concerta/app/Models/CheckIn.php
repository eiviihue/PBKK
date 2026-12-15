<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class CheckIn extends Model
{
    protected $fillable = ['e_ticket_id', 'officer_id', 'checkin_time', 'status', 'note'];
    protected function casts(): array { return ['checkin_time' => 'datetime']; }
    public function eTicket() { return $this->belongsTo(ETicket::class, 'e_ticket_id'); }
    public function officer() { return $this->belongsTo(User::class, 'officer_id'); }
}
