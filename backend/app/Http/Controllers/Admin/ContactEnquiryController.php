<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactEnquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ContactEnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $search = trim($request->string('q')->toString());

        $enquiries = ContactEnquiry::query()
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('full_name', 'like', "%{$search}%")
                        ->orWhere('mobile_number', 'like', "%{$search}%")
                        ->orWhere('subject', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.contact-enquiries.index', [
            'enquiries' => $enquiries,
            'statuses' => ContactEnquiry::STATUSES,
            'selectedStatus' => $status,
            'search' => $search,
        ]);
    }

    public function show(ContactEnquiry $contactEnquiry): View
    {
        return view('admin.contact-enquiries.show', [
            'enquiry' => $contactEnquiry,
            'statuses' => ContactEnquiry::STATUSES,
        ]);
    }

    public function update(Request $request, ContactEnquiry $contactEnquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(ContactEnquiry::STATUSES))],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $contactEnquiry->update($validated);

        return back()->with('success', 'Contact enquiry updated.');
    }

    public function destroy(ContactEnquiry $contactEnquiry): RedirectResponse
    {
        $contactEnquiry->delete();

        return redirect()->route('admin.contact-enquiries.index')
            ->with('success', 'Contact enquiry archived.');
    }
}
