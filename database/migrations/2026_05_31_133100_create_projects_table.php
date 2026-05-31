<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            // English fields
            $table->string('title');
            $table->string('slug')->unique();
            $table->foreignId('service_id')->nullable()->constrained('services')->nullOnDelete();
            $table->string('vehicle_brand');
            $table->string('vehicle_model');
            $table->integer('vehicle_year')->nullable();
            $table->string('location')->nullable();
            $table->text('problem_description')->nullable();
            $table->text('work_completed')->nullable();
            $table->text('materials_used')->nullable();
            $table->text('result_summary')->nullable();
            
            // Arabic fields
            $table->string('title_ar');
            $table->text('problem_description_ar')->nullable();
            $table->text('work_completed_ar')->nullable();
            $table->text('materials_used_ar')->nullable();
            $table->text('result_summary_ar')->nullable();

            $table->date('completion_date')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            
            // SEO fields
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('meta_title_ar')->nullable();
            $table->text('meta_description_ar')->nullable();
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
