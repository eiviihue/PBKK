<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class EventCategory extends Model
{
    protected $fillable = ['category_name', 'slug', 'description'];
    public function events() { return $this->hasMany(Event::class, 'category_id'); }
}
