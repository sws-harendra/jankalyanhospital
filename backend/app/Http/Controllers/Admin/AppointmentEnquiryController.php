<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppointmentEnquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AppointmentEnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $search = trim($request->string('q')->toString());

        $enquiries = AppointmentEnquiry::query()
            ->with(['doctor', 'speciality'])
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('patient_name', 'like', "%{$search}%")
                        ->orWhere('mobile_number', 'like', "%{$search}%")
                        ->orWhere('reference_code', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.appointment-enquiries.index', [
            'enquiries' => $enquiries,
            'statuses' => AppointmentEnquiry::STATUSES,
            'selectedStatus' => $status,
            'search' => $search,
        ]);
    }

    public function show(AppointmentEnquiry $appointmentEnquiry): View
    {
        $appointmentEnquiry->load(['doctor', 'speciality']);

        return view('admin.appointment-enquiries.show', [
            'enquiry' => $appointmentEnquiry,
            'statuses' => AppointmentEnquiry::STATUSES,
        ]);
    }

    public function update(Request $request, AppointmentEnquiry $appointmentEnquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(AppointmentEnquiry::STATUSES))],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $appointmentEnquiry->update($validated);

        return back()->with('success', 'Appointment enquiry status updated.');
    }

    public function destroy(AppointmentEnquiry $appointmentEnquiry): RedirectResponse
    {
        $appointmentEnquiry->delete();

        return redirect()->route('admin.appointment-enquiries.index')
            ->with('success', 'Appointment enquiry archived.');
    }
}
