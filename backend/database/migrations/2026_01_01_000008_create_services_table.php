<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('speciality_id')->nullable()->constrained('specialities')->nullOnDelete();
            $table->string('name', 150);
            $table->string('slug', 160)->unique();
            $table->text('short_description');
            $table->longText('full_description')->nullable();
            $table->json('benefits')->nullable();
            $table->string('icon_name', 60)->default('heart-pulse');
            $table->string('image_path')->nullable();
            $table->boolean('is_emergency_24x7')->default(false)->index();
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
        Schema::dropIfExists('services');
    }
};
