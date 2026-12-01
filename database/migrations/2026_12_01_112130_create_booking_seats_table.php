<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')
                ->constrained('bookings')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('schedule_id')
                ->constrained('schedules')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->string('seat_number', 5);

            // Cegah double-booking kursi pada jadwal yang sama
            $table->unique(['schedule_id', 'seat_number'], 'uq_schedule_seat');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_seats');
    }
};