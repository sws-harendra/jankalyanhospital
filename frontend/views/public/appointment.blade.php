@extends('layouts.app')

@php
    $breadcrumbs = [['label' => 'Appointment Enquiry', 'url' => route('appointment.create')]];
@endphp

@section('content')
<section class="bg-gradient-to-br from-brand-navy via-brand-navy-light to-brand-navy text-white py-12 sm:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
        <div class="text-slate-300 [&_a]:text-slate-200 [&_span]:text-white">
            @include('components.breadcrumbs', ['items' => $breadcrumbs])
        </div>
        <h1 class="text-3xl sm:text-4xl font-extrabold">OPD Appointment Enquiry</h1>
        <p class="text-sm sm:text-base text-slate-200 max-w-2xl">
            Submit your preferred doctor, speciality, and date. Our hospital reception desk will verify availability and call you to confirm.
        </p>
    </div>
</section>

<section class="py-12 sm:py-16 bg-surface-soft">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <div class="lg:col-span-8">
            <div class="hospital-card p-6 sm:p-8 space-y-6">
                @if(session('appointment_success'))
                    @php $receipt = session('appointment_success'); @endphp
                    <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-950 space-y-2">
                        <div class="flex items-center gap-2.5">
                            <i data-lucide="clock-check" class="w-6 h-6 text-brand-green shrink-0"></i>
                            <h2 class="text-lg font-extrabold">Appointment Enquiry Submitted (Pending Staff Verification)</h2>
                        </div>
                        <p class="text-sm">
                            Thank you, <strong>{{ $receipt['patient_name'] }}</strong>. Your enquiry reference code is
                            <span class="px-2 py-0.5 rounded-md bg-white border border-emerald-300 font-mono font-bold text-brand-navy">{{ $receipt['reference_code'] }}</span>.
                        </p>
                        <p class="text-xs text-emerald-800">
                            Preferred Slot: <strong>{{ $receipt['preferred_date'] }}</strong> ({{ $receipt['preferred_time'] }}).
                            Please note: This enquiry is <strong>not yet a confirmed appointment</strong>. Our hospital staff will verify doctor availability and contact you on your mobile number to confirm.
                        </p>
                    </div>
                @endif

                <form method="POST" action="{{ route('appointment.store') }}" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="patient_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Patient Name *</label>
                            <input type="text" id="patient_name" name="patient_name" value="{{ old('patient_name') }}" required
                                   placeholder="Enter patient's full name"
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-navy/20 focus:border-brand-navy">
                            @error('patient_name')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="mobile_number" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Mobile Number *</label>
                            <input type="tel" id="mobile_number" name="mobile_number" value="{{ old('mobile_number') }}" required
                                   placeholder="10-digit mobile number"
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-navy/20 focus:border-brand-navy">
                            @error('mobile_number')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="speciality_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Select Speciality</label>
                            <select id="speciality_id" name="speciality_id"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-brand-navy/20 focus:border-brand-navy">
                                <option value="">-- Any / Not Sure --</option>
                                @foreach($specialities as $spec)
                                    <option value="{{ $spec->id }}" @selected((int) old('speciality_id', $preselectedSpecialityId) === $spec->id)>
                                        {{ $spec->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('speciality_id')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="doctor_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Select Doctor</label>
                            <select id="doctor_id" name="doctor_id"
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-brand-navy/20 focus:border-brand-navy">
                                <option value="">-- Any Available Doctor --</option>
                                @foreach($doctors as $doc)
                                    <option value="{{ $doc->id }}" @selected((int) old('doctor_id', $preselectedDoctorId) === $doc->id)>
                                        {{ $doc->name }} ({{ $doc->primary_speciality?->name ?? $doc->qualification }})
                                    </option>
                                @endforeach
                            </select>
                            @error('doctor_id')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="preferred_date" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Preferred Date *</label>
                            <input type="date" id="preferred_date" name="preferred_date"
                                   min="{{ now()->format('Y-m-d') }}"
                                   value="{{ old('preferred_date', now()->format('Y-m-d')) }}" required
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-navy/20 focus:border-brand-navy">
                            @error('preferred_date')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="preferred_time" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Preferred Time Slot *</label>
                            <select id="preferred_time" name="preferred_time" required
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-brand-navy/20 focus:border-brand-navy">
                                @foreach(['Morning (09:00 AM - 12:00 PM)', 'Afternoon (12:00 PM - 03:00 PM)', 'Evening (04:00 PM - 07:00 PM)'] as $slot)
                                    <option value="{{ $slot }}" @selected(old('preferred_time') === $slot)>{{ $slot }}</option>
                                @endforeach
                            </select>
                            @error('preferred_time')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Email Address (Optional)</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               placeholder="Optional email for updates"
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-navy/20 focus:border-brand-navy">
                        @error('email')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="message" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Brief Symptoms / Notes (Optional)</label>
                        <textarea id="message" name="message" rows="3"
                                  placeholder="Any specific concern or question for the OPD desk..."
                                  class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-navy/20 focus:border-brand-navy">{{ old('message') }}</textarea>
                        @error('message')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="btn-primary w-full sm:w-auto">
                        <i data-lucide="calendar-check" class="w-4 h-4"></i>
                        <span>Submit Appointment Enquiry</span>
                    </button>
                </form>
            </div>
        </div>

        <aside class="lg:col-span-4 space-y-5">
            <div class="hospital-card p-6 space-y-4">
                <h2 class="text-lg font-extrabold text-brand-navy">How Verification Works</h2>
                <ul class="space-y-3 text-xs sm:text-sm text-slate-600">
                    <li class="flex items-start gap-2.5">
                        <span class="w-6 h-6 rounded-full bg-brand-navy text-white text-xs font-bold flex items-center justify-center shrink-0">1</span>
                        <span>Submit your preferred doctor, speciality, and date using this enquiry form.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-6 h-6 rounded-full bg-brand-navy text-white text-xs font-bold flex items-center justify-center shrink-0">2</span>
                        <span>Our reception staff checks live OPD availability and calls you back.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-6 h-6 rounded-full bg-brand-green text-white text-xs font-bold flex items-center justify-center shrink-0">3</span>
                        <span>Your visit slot is confirmed only after staff verification.</span>
                    </li>
                </ul>
            </div>

            <div class="p-6 rounded-2xl bg-red-50 border border-red-200 space-y-3">
                <div class="flex items-center gap-2 text-brand-red font-bold text-sm">
                    <i data-lucide="siren" class="w-5 h-5"></i>
                    <span>Medical Emergency?</span>
                </div>
                <p class="text-xs sm:text-sm text-red-900">
                    Do not wait for an online enquiry in an emergency. Call our 24x7 casualty desk immediately or visit Emergency Reception directly.
                </p>
                <a href="tel:{{ preg_replace('/\s+/', '', $hospital->emergency_phone) }}" class="btn-emergency w-full">
                    <i data-lucide="phone-call" class="w-4 h-4"></i>
                    <span>Call {{ $hospital->emergency_phone }}</span>
                </a>
            </div>
        </aside>
    </div>
</section>
@endsection
