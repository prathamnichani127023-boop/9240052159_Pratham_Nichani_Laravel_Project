<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $t->foreignId('room_id')->constrained('rooms')->restrictOnDelete();
            $t->string('guest_name', 100);
            $t->string('contact', 15);
            $t->date('check_in');
            $t->date('check_out');
            $t->unsignedInteger('guests');
            $t->decimal('total_cost', 10, 2);
            $t->enum('status', ['Pending', 'Confirmed', 'Cancelled', 'Checked In', 'Checked Out'])->default('Pending');
            $t->timestamps();
            $t->index(['room_id', 'check_in', 'check_out']);
            $t->index('status');
        });
    }
    public function down(): void { Schema::dropIfExists('bookings'); }
};
