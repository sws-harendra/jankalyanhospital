<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAppointmentEnquiryRequest;
use App\Models\AppointmentEnquiry;
use App\Models\Doctor;
use App\Models\Speciality;
use App\Services\HospitalCacheService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AppointmentEnquiryController extends Controller
{
    public function __construct(private readonly HospitalCacheService $cacheService) {}

    public function create(Request $request): View
    {
        $doctors = Doctor::published()->with('specialities')->get();
        $specialities = Speciality::published()->get();

        return view('public.appointment', [
            'doctors' => $doctors,
            'specialities' => $specialities,
            'preselectedDoctorId' => $request->integer('doctor'),
            'preselectedSpecialityId' => $request->integer('speciality'),
            'seo' => $this->cacheService->seo('appointment'),
        ]);
    }

    public function store(StoreAppointmentEnquiryRequest $request): RedirectResponse
    {
        $referenceCode = 'JKEH-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

        $enquiry = AppointmentEnquiry::create([
            ...$request->validated(),
            'reference_code' => $referenceCode,
            'status' => 'pending_verification',
            'ip_address' => $request->ip(),
        ]);

        return redirect()
            ->route('appointment.create')
            ->with('appointment_success', [
                'reference_code' => $enquiry->reference_code,
                'patient_name' => $enquiry->patient_name,
                'preferred_date' => $enquiry->preferred_date->format('d M Y'),
                'preferred_time' => $enquiry->preferred_time,
            ]);
    }
}
