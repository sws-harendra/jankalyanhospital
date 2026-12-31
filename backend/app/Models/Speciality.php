<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Speciality extends Model
{
    use HasMediaUrl, SoftDeletes;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'conditions_treated' => 'array',
            'procedures_offered' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function doctors(): BelongsToMany
    {
        return $this->belongsToMany(Doctor::class, 'doctor_specialities')
            ->withPivot('is_primary')
            ->withTimestamps();
    }

    public function services(): HasMany
    {
        return $this->hasMany(Service::class);
    }

    public function opdCharges(): HasMany
    {
        return $this->hasMany(OpdCharge::class);
    }

    public function appointmentEnquiries(): HasMany
    {
        return $this->hasMany(AppointmentEnquiry::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order')->orderBy('name');
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->resolveMediaUrl($this->image_path);
    }
}
