<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('film_id')
                ->constrained('films')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->foreignId('studio_id')
                ->constrained('studios')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
            $table->date('show_date');
            $table->time('show_time');
            $table->unsignedInteger('ticket_price');

            // Cegah bentrok jadwal di studio, tanggal, dan jam yang sama
            $table->unique(['studio_id', 'show_date', 'show_time'], 'uq_studio_schedule');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};