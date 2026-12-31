<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('slug', 160)->unique();
            $table->string('qualification');
            $table->string('designation')->nullable();
            $table->unsignedSmallInteger('experience_years')->default(0);
            $table->string('experience_label', 60)->nullable();
            $table->string('photo_path')->nullable();
            $table->longText('bio')->nullable();
            $table->string('opd_fee', 60)->nullable();
            $table->string('consultation_type', 80)->default('OPD Consultation');
            $table->string('available_days', 120)->nullable();
            $table->string('opd_timing', 120)->nullable();
            $table->string('languages', 150)->nullable();
            $table->string('registration_number', 80)->nullable();
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->boolean('is_featured')->default(true)->index();
            $table->boolean('is_published')->default(true)->index();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};
