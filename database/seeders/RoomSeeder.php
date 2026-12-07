<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            ['101', 'Single', 1, 1800],
            ['102', 'Single', 1, 1800],
            ['201', 'Double', 2, 3200],
            ['202', 'Double', 2, 3200],
            ['203', 'Family', 4, 4800],
            ['301', 'Deluxe', 3, 6000],
            ['302', 'Suite',  4, 9500],
        ];

        foreach ($rooms as [$no, $type, $cap, $price]) {
            Room::updateOrCreate(
                ['room_number' => $no],
                ['type' => $type, 'capacity' => $cap, 'price_per_night' => $price, 'is_active' => true]
            );
        }
    }
}
