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
        Schema::create('drivers', function (Blueprint $table) {
            $table->id('driver_id');
            $table->string('phone_number', 15)->unique();
            $table->string('city', 50);
            $table->string('first_name', 50);
            $table->string('last_name', 50); 
            $table->string('profile_photo');
            $table->string('vehicle_make', 50);
            $table->string('vehicle_category', 50);
            $table->string('vehicle_model', 50);
            $table->string('vehicle_color', 30);
            $table->integer('vehicle_year');
            $table->string('license_plate', 20)->unique();
            $table->string('license_number', 30);
            $table->string('license_country', 50);
            $table->date('license_issue_date');
            $table->date('license_expiry_date');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};