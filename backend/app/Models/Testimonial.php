<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasMediaUrl;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'review_date' => 'date',
            'is_verified' => 'boolean',
            'is_sample_demo' => 'boolean',
            'is_approved' => 'boolean',
        ];
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('is_approved', true)->orderBy('sort_order')->latest('review_date');
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->resolveMediaUrl($this->patient_photo);
    }
}
