<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('driver_coordinates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('driver_id')->unique(); // Unique for one-to-one relationship
            $table->foreign('driver_id')
                ->references('driver_id') // Match the primary key in the drivers table
                ->on('drivers')
                ->onDelete('cascade');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('driver_coordinates');
    }
};
