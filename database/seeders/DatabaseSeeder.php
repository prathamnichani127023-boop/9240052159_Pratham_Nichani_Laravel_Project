<?php
namespace Database\Seeders;

use App\Models\{Category, Room, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@hotel.com'], [
            'name' => 'Hotel Admin', 'phone' => '9999999999', 'role' => 'admin', 'password' => Hash::make('Admin@123'),
        ]);
        User::updateOrCreate(['email' => 'user@hotel.com'], [
            'name' => 'Demo User', 'phone' => '8888888888', 'role' => 'user', 'password' => Hash::make('User@1234'),
        ]);

        $cats = [
            'Standard' => ['Comfortable room with essential amenities.', 1500, 2],
            'Deluxe'   => ['Spacious room with city view and breakfast.', 2800, 3],
            'Suite'    => ['Luxury suite with living area and premium services.', 5500, 4],
        ];
        $n = 101;
        foreach ($cats as $name => [$desc, $price, $cap]) {
            $c = Category::firstOrCreate(['category_name' => $name], ['description' => $desc]);
            for ($i = 0; $i < 3; $i++, $n++) {
                Room::firstOrCreate(['room_number' => (string) $n], [
                    'category_id' => $c->id, 'price' => $price, 'capacity' => $cap, 'description' => $desc, 'status' => 'Available',
                ]);
            }
        }
    }
}
