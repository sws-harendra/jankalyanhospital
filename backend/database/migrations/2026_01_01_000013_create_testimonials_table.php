<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('testimonials', function (Blueprint $table) {
            $table->id();
            $table->string('patient_name', 120);
            $table->string('patient_photo')->nullable();
            $table->string('department_or_treatment', 120)->nullable();
            $table->text('review');
            $table->unsignedTinyInteger('rating')->nullable();
            $table->date('review_date')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_sample_demo')->default(false);
            $table->boolean('is_approved')->default(true)->index();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('testimonials');
    }
};
