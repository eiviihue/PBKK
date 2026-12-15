<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['booking_id', 'payment_reference', 'payment_method', 'amount', 'payment_status', 'paid_at'];
    protected function casts(): array { return ['paid_at' => 'datetime']; }
    public function booking() { return $this->belongsTo(Booking::class); }
    public function logs() { return $this->hasMany(PaymentLog::class); }
}
