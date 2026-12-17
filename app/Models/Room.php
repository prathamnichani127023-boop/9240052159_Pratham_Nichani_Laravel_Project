<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $fillable = ['category_id', 'room_number', 'price', 'capacity', 'description', 'status'];
    public function category() { return $this->belongsTo(Category::class); }
    public function bookings() { return $this->hasMany(Booking::class); }
}
