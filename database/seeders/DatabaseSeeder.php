<?php

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Room;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RoomSeeder::class);

        User::updateOrCreate(['email' => 'admin@hotel.com'], [
            'name' => 'Hotel Admin', 'phone' => '9000000000',
            'password' => Hash::make('password'), 'role' => 'admin',
        ]);

        $guest = User::updateOrCreate(['email' => 'guest@hotel.com'], [
            'name' => 'Demo Guest', 'phone' => '9811122233',
            'password' => Hash::make('password'), 'role' => 'user',
        ]);

        if (Booking::exists()) {
            return;
        }

        // A few sample bookings so the dashboard and filters have data.
        $samples = [
            ['201', 1, 3, 2, BookingStatus::Confirmed, $guest->id, 'Demo Guest', 'guest@hotel.com', '9811122233'],
            ['302', 5, 8, 3, BookingStatus::Pending,   null,       'Rahul Mehta', 'rahul@example.com', '9822233344'],
            ['101', 0, 2, 1, BookingStatus::CheckedIn, null,       'Priya Shah',  'priya@example.com', '9833344455'],
            ['203', 10, 14, 4, BookingStatus::Cancelled, null,     'Amit Patel',  'amit@example.com', '9844455566'],
        ];

        foreach ($samples as [$no, $inDays, $outDays, $guests, $status, $uid, $name, $email, $phone]) {
            $room = Room::where('room_number', $no)->first();
            $in   = now()->addDays($inDays)->toDateString();
            $out  = now()->addDays($outDays)->toDateString();

            Booking::create([
                'user_id' => $uid, 'room_id' => $room->id,
                'guest_name' => $name, 'guest_email' => $email, 'guest_phone' => $phone,
                'check_in' => $in, 'check_out' => $out, 'guests' => $guests,
                'total_cost' => Booking::calculateTotal($room, $in, $out), 'status' => $status,
            ]);
        }
    }
}
