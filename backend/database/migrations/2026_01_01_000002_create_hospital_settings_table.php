<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hospital_settings', function (Blueprint $table) {
            $table->id();
            $table->string('hospital_name');
            $table->string('trust_name')->nullable();
            $table->string('tagline')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('emergency_phone', 40);
            $table->string('primary_phone', 40);
            $table->string('secondary_phone', 40)->nullable();
            $table->string('whatsapp_number', 40)->nullable();
            $table->string('email')->nullable();
            $table->text('address');
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('pincode', 20)->nullable();
            $table->text('google_maps_embed_url')->nullable();
            $table->string('google_maps_link', 500)->nullable();
            $table->string('opd_timings_summary')->nullable();
            $table->string('working_hours')->nullable();
            $table->string('hero_badge')->nullable();
            $table->string('hero_heading')->nullable();
            $table->text('hero_subheading')->nullable();
            $table->string('hero_image')->nullable();
            $table->text('about_summary')->nullable();
            $table->longText('history')->nullable();
            $table->text('mission')->nullable();
            $table->text('vision')->nullable();
            $table->json('core_values')->nullable();
            $table->text('infrastructure_summary')->nullable();
            $table->text('why_choose_us_summary')->nullable();
            $table->json('certifications')->nullable();
            $table->text('opd_fee_note')->nullable();
            $table->string('footer_description', 500)->nullable();
            $table->string('facebook_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('youtube_url')->nullable();
            $table->string('twitter_url')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hospital_settings');
    }
};
