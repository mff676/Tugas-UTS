<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('studios', function (Blueprint $table) {
            $table->id();
            $table->string('studio_name', 50)->unique();
            $table->enum('studio_type', ['Regular', 'Premiere', 'IMAX'])->default('Regular');
            $table->unsignedTinyInteger('total_rows')->default(5);
            $table->unsignedTinyInteger('seats_per_row')->default(8);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('studios');
    }
};