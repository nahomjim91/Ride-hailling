<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('save_place_passengers', function (Blueprint $table) {
            $table->id();
            $table->string('placename');
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->string('passenger_id');
            $table->timestamps();

            $table->foreign('passenger_id')->references('id')->on('passengers')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('save_place_passengers');
    }
};
