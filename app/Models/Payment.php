<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['booking_id', 'amount', 'payment_method', 'payment_status', 'transaction_id', 'payment_date'];
    protected $casts = ['payment_date' => 'date'];
    public function booking() { return $this->belongsTo(Booking::class); }

    /** Statuses a customer may still pay from. */
    public const PAYABLE = ['Pending', 'Failed'];

    public function badge(): string
    {
        return match ($this->payment_status) {
            'Paid' => 'success', 'Pending' => 'warning', 'Failed' => 'danger', default => 'secondary',
        };
    }

    /** Can the customer pay this right now? (unpaid and the booking is still live) */
    public function isPayable(): bool
    {
        return in_array($this->payment_status, self::PAYABLE)
            && in_array($this->booking->status, Booking::ACTIVE);
    }
}
