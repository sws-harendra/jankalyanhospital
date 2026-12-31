<?php

namespace App\Models;

use App\Models\Concerns\HasMediaUrl;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Doctor extends Model
{
    use HasMediaUrl, SoftDeletes;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function specialities(): BelongsToMany
    {
        return $this->belongsToMany(Speciality::class, 'doctor_specialities')
            ->withPivot('is_primary')
            ->withTimestamps();
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(DoctorSchedule::class);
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

    public function getPrimarySpecialityAttribute(): ?Speciality
    {
        return $this->specialities->firstWhere('pivot.is_primary', true)
            ?? $this->specialities->first();
    }

    public function getPhotoUrlAttribute(): ?string
    {
        return $this->resolveMediaUrl($this->photo_path);
    }
}
