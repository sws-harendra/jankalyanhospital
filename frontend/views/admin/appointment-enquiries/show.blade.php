@extends('layouts.admin')

@section('title', 'Manage Appointment Enquiry')
@section('header', 'Appointment Enquiry: ' . $enquiry->reference_code)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <div>
                <span class="font-mono text-xs font-bold text-brand-green">{{ $enquiry->reference_code }}</span>
                <h2 class="text-xl font-extrabold text-brand-navy">{{ $enquiry->patient_name }}</h2>
            </div>
            <span class="text-xs text-slate-500">Submitted {{ $enquiry->created_at->format('d M Y, h:i A') }}</span>
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <dt class="text-xs font-semibold uppercase text-slate-400">Mobile Number</dt>
                <dd class="font-bold text-brand-navy mt-0.5">{{ $enquiry->mobile_number }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase text-slate-400">Email</dt>
                <dd class="text-slate-700 mt-0.5">{{ $enquiry->email ?: 'Not provided' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase text-slate-400">Requested Doctor</dt>
                <dd class="text-slate-700 mt-0.5">{{ $enquiry->doctor?->name ?? 'Any Available Doctor' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase text-slate-400">Requested Speciality</dt>
                <dd class="text-slate-700 mt-0.5">{{ $enquiry->speciality?->name ?? 'Not specified' }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase text-slate-400">Preferred Date</dt>
                <dd class="font-semibold text-brand-navy mt-0.5">{{ $enquiry->preferred_date->format('d M Y') }}</dd>
            </div>
            <div>
                <dt class="text-xs font-semibold uppercase text-slate-400">Preferred Time Slot</dt>
                <dd class="text-slate-700 mt-0.5">{{ $enquiry->preferred_time }}</dd>
            </div>
        </dl>

        @if($enquiry->message)
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-700">
                <p class="text-xs font-semibold uppercase text-slate-400 mb-1">Patient Message / Notes</p>
                <p>{{ $enquiry->message }}</p>
            </div>
        @endif
    </div>

    <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <h3 class="text-lg font-bold text-brand-navy">Staff Verification &amp; Status</h3>
        <form method="POST" action="{{ route('admin.appointment-enquiries.update', $enquiry) }}" class="space-y-4">
            @csrf @method('PUT')

            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Verification Status</label>
                <select name="status" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm bg-white">
                    @foreach($statuses as $key => $label)
                        <option value="{{ $key }}" @selected(old('status', $enquiry->status) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Internal Staff Notes</label>
                <textarea name="admin_notes" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm" placeholder="Record call confirmation or schedule update...">{{ old('admin_notes', $enquiry->admin_notes) }}</textarea>
            </div>

            <div class="flex gap-3">
                <button type="submit" class="btn-primary">Update Status</button>
                <a href="{{ route('admin.appointment-enquiries.index') }}" class="btn-secondary">Back</a>
            </div>
        </form>
    </div>
</div>
@endsection
