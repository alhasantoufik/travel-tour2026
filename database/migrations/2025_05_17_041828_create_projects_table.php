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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('project_categories')->onDelete('cascade');
            $table->string('project_code');
            $table->string('project_title');
            $table->string('client_name');
            $table->string('contractor_name')->nullable();
            $table->string('supervisor_name')->nullable();
            $table->string('contact_number')->nullable();
            $table->string('location');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->decimal('budget', 15, 2)->nullable();
            $table->decimal('actual_cost', 15, 2)->nullable();
            $table->tinyInteger('progress_percent')->default(0);
            $table->enum('status', ['Planned', 'Ongoing', 'On Hold', 'Completed'])->default('Planned');
            $table->date('start_date');
            $table->date('completed_at');
            $table->string('project_slug')->nullable();
            $table->longText('description')->nullable();
            $table->json('documents')->nullable();
            $table->longText('project_challenges')->nullable();
            $table->longText('issue_resolution_summary')->nullable();
            $table->longText('construction_methodology')->nullable();
            $table->string('project_url')->nullable();
            $table->string('thumbnail_image')->nullable();
            $table->string('detail_page_image')->nullable();
            $table->string('project_challenges_image')->nullable();
            $table->string('issue_resolution_image')->nullable();
            $table->json('tags')->nullable();
            $table->tinyInteger('is_active')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
