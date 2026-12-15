<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class PaymentLog extends Model
{
    protected $fillable = ['payment_id', 'gateway_event_id', 'payload', 'signature_valid', 'processed_at'];
    protected function casts(): array { return ['processed_at' => 'datetime', 'signature_valid' => 'boolean']; }
    public function payment() { return $this->belongsTo(Payment::class); }
}
