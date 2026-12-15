# Hotel Booking Management System (Laravel 10)

Admin + User portal: rooms, categories, customers, bookings, payments, reports.
Stack: PHP 8.1, Laravel 10, MySQL (`hotel_booking_db`), Bootstrap 5, Laragon.

## Setup (Laragon / Windows)
This is already a complete Laravel 10 project (only `vendor/` is missing - Composer creates it).
1. Put the `hotel-booking` folder in `C:\laragon\www\`
2. In phpMyAdmin create database `hotel_booking_db` (`.env` is already configured, user `root`, empty password).
3. Open terminal in the project folder and run:
   ```
   composer install
   php artisan migrate --seed
   php artisan serve
   ```
   Open http://127.0.0.1:8000
   (If you get an encryption key error: `php artisan key:generate`)

## Demo logins
| Role  | Email           | Password  |
|-------|-----------------|-----------|
| Admin | admin@hotel.com | Admin@123 |
| User  | user@hotel.com  | User@1234 |

## Business rules implemented
- Unique email and unique room number (DB unique indexes + validation)
- check-out > check-in; check-in cannot be in the past (new/edited bookings)
- guests <= room capacity
- total_cost = nights x room price (calculated server-side)
- No overlapping bookings for a room (Pending/Confirmed/Checked In block; Cancelled/Checked Out do not)
- Row lock on room inside a DB transaction to stop double-booking
- Passwords hashed with `Hash::make`
- Role-based access (`RoleMiddleware`), users can only touch their own bookings
- Cancelling a booking refunds a Paid payment (status -> Refunded)
- Search by guest name; filter by check-in date and status (admin + user)

## Structure
- `app/Services/BookingService.php` - all booking rules (validation rules, availability, cost, cancel)
- `app/Http/Controllers/Admin/*`, `User/*` - panels
- `database/migrations` - users(+phone, role), categories, rooms, bookings, payments
- `resources/views` - Blade + Bootstrap
