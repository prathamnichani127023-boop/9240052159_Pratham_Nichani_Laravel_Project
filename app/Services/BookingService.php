<?php
namespace App\Services;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Room;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public static function rules(bool $creating): array
    {
        return [
            'room_id'    => 'required|exists:rooms,id',
            'guest_name' => 'required|string|max:100',
            'contact'    => ['required', 'regex:/^[0-9+\-\s]{10,15}$/'],
            'check_in'   => $creating ? 'required|date|after_or_equal:today' : 'required|date',
            'check_out'  => 'required|date|after:check_in',
            'guests'     => 'required|integer|min:1',
        ];
    }

    public static function isAvailable(int $roomId, $in, $out, ?int $ignoreId = null): bool
    {
        return !Booking::where('room_id', $roomId)
            ->whereIn('status', Booking::ACTIVE)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->where('check_in', '<', $out)
            ->where('check_out', '>', $in)
            ->exists();
    }

    /**
     * Create or update a booking with all business rules, inside a transaction
     * (row lock on the room prevents double-booking by concurrent requests).
     */
    public static function save(?Booking $booking, array $data, int $userId, ?string $paymentMethod = null): Booking
    {
        return DB::transaction(function () use ($booking, $data, $userId, $paymentMethod) {
            $room = Room::lockForUpdate()->findOrFail($data['room_id']);
            $status = $data['status'] ?? ($booking->status ?? 'Pending');
            $blocks = in_array($status, Booking::ACTIVE);

            if ($blocks) {
                if ((!$booking || $booking->room_id != $room->id) && $room->status !== 'Available') {
                    throw ValidationException::withMessages(['room_id' => 'This room is under maintenance.']);
                }
                if ($data['guests'] > $room->capacity) {
                    throw ValidationException::withMessages(['guests' => "Maximum {$room->capacity} guests allowed in this room."]);
                }
                if (!self::isAvailable($room->id, $data['check_in'], $data['check_out'], $booking?->id)) {
                    throw ValidationException::withMessages(['check_in' => 'Room is already booked for the selected dates.']);
                }
            }

            $nights = Carbon::parse($data['check_in'])->diffInDays(Carbon::parse($data['check_out']));
            $data['total_cost'] = $nights * $room->price;
            $data['status'] = $status;

            if ($booking) {
                $booking->update($data);
                if ($booking->payment && $booking->payment->payment_status === 'Pending') {
                    $booking->payment->update(['amount' => $data['total_cost']]);
                }
            } else {
                $data['user_id'] = $userId;
                $booking = Booking::create($data);
                Payment::create([
                    'booking_id' => $booking->id,
                    'amount' => $data['total_cost'],
                    'payment_method' => $paymentMethod ?: 'Cash',
                    'payment_status' => 'Pending',
                ]);
            }
            return $booking;
        });
    }

    public static function cancel(Booking $booking): void
    {
        DB::transaction(function () use ($booking) {
            $booking->update(['status' => 'Cancelled']);
            $p = $booking->payment;
            if ($p && $p->payment_status === 'Paid') {
                $p->update(['payment_status' => 'Refunded']);
            }
        });
    }
}
