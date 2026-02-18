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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('phone');
            $table->string('email');
            $table->date('check_in');
            $table->date('check_out');
            $table->unsignedInteger('number_of_guest');
            $table->unsignedBigInteger('room_category_id');
            $table->foreign('room_category_id')->references('id')->on('room_categories')->onDelete('cascade');
            $table->tinyInteger('booking_status')->default(1);
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
