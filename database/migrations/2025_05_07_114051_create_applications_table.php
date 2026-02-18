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
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->string('father_name', 100);
            $table->string('mother_name', 100);
            $table->date('date_of_birth');
            $table->string('gender', 10);
            $table->string('blood_group', 3);
            $table->string('marital_status', 20);
            $table->string('national_id_no', 20);
            $table->string('occupation', 100);
            $table->decimal('monthly_income', 10, 2)->default(0);
            $table->string('present_address', 255);
            $table->string('permanent_address', 255);
            $table->string('phone', 20);
            $table->string('email', 255)->unique();
            $table->string('educational_qualification', 255);
            $table->string('image')->nullable();
            $table->string('signature')->nullable();
            $table->string('status')->default('Pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
