@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header', 'Hospital Admin Dashboard')

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">
    <div class="bg-white rounded-2xl border border-slate-200 p-5 flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold uppercase text-slate-500">Total Doctors</p>
            <p class="text-2xl font-extrabold text-brand-navy mt-1">{{ $stats['doctors'] }}</p>
        </div>
        <span class="w-11 h-11 rounded-xl bg-blue-50 text-brand-navy flex items-center justify-center">
            <i data-lucide="user-round-check" class="w-5 h-5"></i>
        </span>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5 flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold uppercase text-slate-500">Specialities</p>
            <p class="text-2xl font-extrabold text-brand-navy mt-1">{{ $stats['specialities'] }}</p>
        </div>
        <span class="w-11 h-11 rounded-xl bg-emerald-50 text-brand-green flex items-center justify-center">
            <i data-lucide="stethoscope" class="w-5 h-5"></i>
        </span>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5 flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold uppercase text-slate-500">Services</p>
            <p class="text-2xl font-extrabold text-brand-navy mt-1">{{ $stats['services'] }}</p>
        </div>
        <span class="w-11 h-11 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center">
            <i data-lucide="heart-pulse" class="w-5 h-5"></i>
        </span>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5 flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold uppercase text-slate-500">Appointment Enquiries</p>
            <p class="text-2xl font-extrabold text-brand-navy mt-1">{{ $stats['appointment_enquiries'] }}</p>
            <p class="text-[11px] text-amber-700 font-semibold mt-0.5">{{ $stats['pending_appointments'] }} pending verification</p>
        </div>
        <span class="w-11 h-11 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center">
            <i data-lucide="calendar-check" class="w-5 h-5"></i>
        </span>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5 flex items-center justify-between">
        <div>
            <p class="text-xs font-semibold uppercase text-slate-500">Contact Enquiries</p>
            <p class="text-2xl font-extrabold text-brand-navy mt-1">{{ $stats['contact_enquiries'] }}</p>
            <p class="text-[11px] text-brand-red font-semibold mt-0.5">{{ $stats['new_contacts'] }} new messages</p>
        </div>
        <span class="w-11 h-11 rounded-xl bg-red-50 text-brand-red flex items-center justify-center">
            <i data-lucide="inbox" class="w-5 h-5"></i>
        </span>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
    <!-- Recent Appointment Enquiries -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-bold text-brand-navy">Recent Appointment Enquiries</h2>
            <a href="{{ route('admin.appointment-enquiries.index') }}" class="text-xs font-semibold text-brand-green hover:underline">View All</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                    <tr>
                        <th class="px-5 py-3 text-left">Patient</th>
                        <th class="px-5 py-3 text-left">Doctor / Dept</th>
                        <th class="px-5 py-3 text-left">Preferred Date</th>
                        <th class="px-5 py-3 text-left">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentAppointments as $item)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3">
                                <a href="{{ route('admin.appointment-enquiries.show', $item) }}" class="font-semibold text-brand-navy hover:underline">{{ $item->patient_name }}</a>
                                <div class="text-xs text-slate-500">{{ $item->mobile_number }}</div>
                            </td>
                            <td class="px-5 py-3 text-xs text-slate-600">
                                {{ $item->doctor?->name ?? 'Any Doctor' }}
                                <div class="text-slate-400">{{ $item->speciality?->name }}</div>
                            </td>
                            <td class="px-5 py-3 text-xs text-slate-600">{{ $item->preferred_date->format('d M Y') }}</td>
                            <td class="px-5 py-3">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                    {{ \App\Models\AppointmentEnquiry::STATUSES[$item->status] ?? $item->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-5 py-6 text-center text-slate-400 text-xs">No appointment enquiries yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Contact Enquiries -->
    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-bold text-brand-navy">Recent Contact Enquiries</h2>
            <a href="{{ route('admin.contact-enquiries.index') }}" class="text-xs font-semibold text-brand-green hover:underline">View All</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
                    <tr>
                        <th class="px-5 py-3 text-left">Sender</th>
                        <th class="px-5 py-3 text-left">Subject</th>
                        <th class="px-5 py-3 text-left">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($recentContacts as $item)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3">
                                <a href="{{ route('admin.contact-enquiries.show', $item) }}" class="font-semibold text-brand-navy hover:underline">{{ $item->full_name }}</a>
                                <div class="text-xs text-slate-500">{{ $item->mobile_number }}</div>
                            </td>
                            <td class="px-5 py-3 text-xs text-slate-600">{{ \Illuminate\Support\Str::limit($item->subject, 40) }}</td>
                            <td class="px-5 py-3">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-brand-navy border border-blue-200">
                                    {{ \App\Models\ContactEnquiry::STATUSES[$item->status] ?? $item->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="px-5 py-6 text-center text-slate-400 text-xs">No contact messages yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
