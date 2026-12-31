<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppointmentEnquiry;
use App\Models\ContactEnquiry;
use App\Models\Doctor;
use App\Models\Service;
use App\Models\Speciality;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'stats' => [
                'doctors' => Doctor::count(),
                'specialities' => Speciality::count(),
                'services' => Service::count(),
                'contact_enquiries' => ContactEnquiry::count(),
                'appointment_enquiries' => AppointmentEnquiry::count(),
                'pending_appointments' => AppointmentEnquiry::where('status', 'pending_verification')->count(),
                'new_contacts' => ContactEnquiry::where('status', 'new')->count(),
            ],
            'recentAppointments' => AppointmentEnquiry::with(['doctor', 'speciality'])
                ->latest()
                ->take(6)
                ->get(),
            'recentContacts' => ContactEnquiry::latest()
                ->take(6)
                ->get(),
        ]);
    }
}
