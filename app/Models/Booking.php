<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class Booking extends Model
{
    public const STATUSES = ['Pending', 'Confirmed', 'Cancelled', 'Checked In', 'Checked Out'];
    /** Statuses that block a room. Cancelled / Checked Out never block. */
    public const ACTIVE = ['Pending', 'Confirmed', 'Checked In'];

    protected $fillable = ['user_id', 'room_id', 'guest_name', 'contact', 'check_in', 'check_out', 'guests', 'total_cost', 'status'];
    protected $casts = ['check_in' => 'date', 'check_out' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
    public function room() { return $this->belongsTo(Room::class); }
    public function payment() { return $this->hasOne(Payment::class); }

    public function getNightsAttribute(): int { return $this->check_in->diffInDays($this->check_out); }

    public function badge(): string
    {
        return match ($this->status) {
            'Confirmed' => 'success', 'Pending' => 'warning', 'Cancelled' => 'danger',
            'Checked In' => 'primary', default => 'secondary',
        };
    }

    /** Search by guest name, filter by check-in date and status. */
    public function scopeFilter(Builder $q, Request $r): Builder
    {
        return $q->when($r->filled('guest_name'), fn ($x) => $x->where('guest_name', 'like', '%' . $r->guest_name . '%'))
                 ->when($r->filled('check_in'), fn ($x) => $x->whereDate('check_in', $r->check_in))
                 ->when($r->filled('status'), fn ($x) => $x->where('status', $r->status));
    }
}
