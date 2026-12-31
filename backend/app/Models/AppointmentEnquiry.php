<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AppointmentEnquiry extends Model
{
    use SoftDeletes;

    protected $guarded = ['id'];

    public const STATUSES = [
        'pending_verification' => 'Pending Staff Verification',
        'contacted' => 'Patient Contacted',
        'verified' => 'Verified by Hospital Staff',
        'rescheduled' => 'Rescheduled',
        'cancelled' => 'Cancelled',
    ];

    protected function casts(): array
    {
        return [
            'preferred_date' => 'date',
        ];
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function speciality(): BelongsTo
    {
        return $this->belongsTo(Speciality::class);
    }
}
