<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('radii', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ground_id')->constrained('data_tanahs')->onDelete('cascade');
            $table->decimal('x', 15, 4);
            $table->decimal('y', 15, 4);
            $table->decimal('latitude', 11, 8);
            $table->decimal('longitude', 11, 8);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('radii');
    }
};
