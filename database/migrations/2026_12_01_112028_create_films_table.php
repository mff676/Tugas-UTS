<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('films', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('genre', 100);
            $table->unsignedInteger('duration_minutes');
            $table->enum('age_rating', ['SU', '13+', '17+', '21+'])->default('13+');
            $table->text('synopsis');
            $table->string('poster_url', 255)->nullable();
            $table->enum('status', ['now_playing', 'coming_soon'])->default('now_playing');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('films');
    }
};