<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use Illuminate\Database\Eloquent\Model;

class HospitalSetting extends Model
{
    use HasMediaUrl;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'core_values' => 'array',
            'certifications' => 'array',
        ];
    }

    public function getLogoUrlAttribute(): string
    {
        return $this->resolveMediaUrl($this->logo_path, asset('images/logo.jpg')) ?? asset('images/logo.jpg');
    }

    public function getHeroImageUrlAttribute(): ?string
    {
        return $this->resolveMediaUrl($this->hero_image);
    }

    public function getWhatsappUrlAttribute(): ?string
    {
        if (blank($this->whatsapp_number)) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $this->whatsapp_number);
        return $digits ? 'https://wa.me/' . $digits : null;
    }

    public static function current(): self
    {
        return static::query()->first() ?? new static([
            'hospital_name' => 'Jan Kalyan Charitable Emergency Hospital',
            'trust_name' => 'Run By Jan Kalyan Charitable Trust',
            'emergency_phone' => '+91 00000 00000',
            'primary_phone' => '+91 00000 00000',
            'address' => 'Hospital Address (Configurable in Admin Panel)',
        ]);
    }
}
