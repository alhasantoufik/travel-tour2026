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
        if (!Schema::hasTable('rooms')) {
            Schema::create('rooms', function (Blueprint $table) {
                $table->id();
                $table->integer('room_category_id');
                $table->string('cottage_type');
                $table->longText('description');
                $table->string('area');
                $table->float('holiday_price');
                $table->float('regular_price');
                $table->string('number_of_guest');
                $table->string('image_one');
                $table->string('image_two');
                $table->tinyInteger('is_active');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
