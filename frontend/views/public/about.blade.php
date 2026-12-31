@extends('layouts.app')

@php
    $breadcrumbs = [['label' => 'About Us', 'url' => route('about')]];
@endphp

@section('content')
<section class="bg-gradient-to-br from-brand-navy via-brand-navy-light to-brand-navy text-white py-14 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
        <div class="text-slate-300 [&_a]:text-slate-200 [&_span]:text-white">
            @include('components.breadcrumbs', ['items' => $breadcrumbs])
        </div>
        <h1 class="text-3xl sm:text-4xl font-extrabold">About {{ $hospital->hospital_name }}</h1>
        <p class="text-base sm:text-lg text-slate-200 max-w-3xl">
            {{ $hospital->trust_name }} &mdash; Committed to ethical, accessible, and compassionate multi-speciality &amp; emergency healthcare.
        </p>
    </div>
</section>

<!-- Introduction & History -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        <div class="lg:col-span-7 space-y-6">
            <span class="section-badge">
                <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                <span>Hospital Introduction &amp; History</span>
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-navy">Serving the Community with Dedication</h2>
            @if($hospital->about_summary)
                <p class="text-base text-slate-600 leading-relaxed">{{ $hospital->about_summary }}</p>
            @endif
            @if($hospital->history)
                <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 space-y-2">
                    <h3 class="text-base font-bold text-brand-navy">Our Journey</h3>
                    <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $hospital->history }}</p>
                </div>
            @endif
        </div>

        <div class="lg:col-span-5 space-y-5">
            <div class="p-6 rounded-2xl bg-brand-navy text-white space-y-4">
                <div class="flex items-center gap-3">
                    <img src="{{ $hospital->logo_url }}" alt="{{ $hospital->hospital_name }}" class="w-16 h-16 rounded-full bg-white p-1">
                    <div>
                        <h3 class="font-bold text-lg leading-snug">{{ $hospital->hospital_name }}</h3>
                        <p class="text-xs text-emerald-300">{{ $hospital->trust_name }}</p>
                    </div>
                </div>
                <div class="pt-3 border-t border-white/15 space-y-2 text-sm text-slate-200">
                    <p><strong class="text-white">24x7 Emergency:</strong> {{ $hospital->emergency_phone }}</p>
                    <p><strong class="text-white">OPD Helpdesk:</strong> {{ $hospital->primary_phone }}</p>
                    <p><strong class="text-white">OPD Timings:</strong> {{ $hospital->opd_timings_summary ?: 'As per doctor schedule' }}</p>
                </div>
            </div>

            @if($statistics->isNotEmpty())
                <div class="grid grid-cols-2 gap-3">
                    @foreach($statistics->take(4) as $stat)
                        <div class="p-4 rounded-2xl bg-surface-soft border border-slate-200 text-center">
                            <div class="text-2xl font-extrabold text-brand-navy">{{ $stat->value_text }}</div>
                            <div class="text-xs font-medium text-slate-600 mt-1">{{ $stat->label }}</div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Mission, Vision & Core Values -->
<section class="py-16 bg-surface-soft border-y border-slate-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="hospital-card p-8 space-y-3">
                <div class="w-12 h-12 rounded-2xl bg-brand-navy text-white flex items-center justify-center">
                    <i data-lucide="target" class="w-6 h-6"></i>
                </div>
                <h2 class="text-xl font-extrabold text-brand-navy">Our Mission</h2>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">{{ $hospital->mission }}</p>
            </div>
            <div class="hospital-card p-8 space-y-3">
                <div class="w-12 h-12 rounded-2xl bg-brand-green text-white flex items-center justify-center">
                    <i data-lucide="eye" class="w-6 h-6"></i>
                </div>
                <h2 class="text-xl font-extrabold text-brand-navy">Our Vision</h2>
                <p class="text-sm sm:text-base text-slate-600 leading-relaxed">{{ $hospital->vision }}</p>
            </div>
        </div>

        @if(!empty($hospital->core_values))
            <div class="hospital-card p-8">
                <h2 class="text-xl font-extrabold text-brand-navy mb-5">Our Core Values</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($hospital->core_values as $value)
                        <div class="flex items-start gap-3 p-4 rounded-xl bg-slate-50 border border-slate-200/70">
                            <i data-lucide="check-circle-2" class="w-5 h-5 text-brand-green shrink-0 mt-0.5"></i>
                            <span class="text-sm font-semibold text-slate-700">{{ $value }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Infrastructure & Why Choose Us -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-2 gap-10">
        <div class="space-y-4">
            <span class="section-badge"><i data-lucide="hospital" class="w-3.5 h-3.5"></i><span>Infrastructure</span></span>
            <h2 class="text-2xl font-extrabold text-brand-navy">Hospital Infrastructure</h2>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed">{{ $hospital->infrastructure_summary }}</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-2">
                @foreach($facilities->take(6) as $facility)
                    <div class="p-3.5 rounded-xl border border-slate-200 flex items-center gap-3">
                        <span class="w-9 h-9 rounded-lg bg-emerald-50 text-brand-green flex items-center justify-center shrink-0">
                            <i data-lucide="{{ $facility->icon_name ?: 'building-2' }}" class="w-4 h-4"></i>
                        </span>
                        <span class="text-sm font-semibold text-brand-navy">{{ $facility->name }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="space-y-4">
            <span class="section-badge"><i data-lucide="shield-check" class="w-3.5 h-3.5"></i><span>Why Choose Us</span></span>
            <h2 class="text-2xl font-extrabold text-brand-navy">Patient-First Commitment</h2>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed">{{ $hospital->why_choose_us_summary }}</p>

            @if(!empty($hospital->certifications))
                <div class="pt-4">
                    <h3 class="text-base font-bold text-brand-navy mb-3">Registrations &amp; Standards</h3>
                    <ul class="space-y-2">
                        @foreach($hospital->certifications as $cert)
                            <li class="flex items-center gap-2.5 text-sm text-slate-700">
                                <i data-lucide="badge-check" class="w-4 h-4 text-brand-green shrink-0"></i>
                                <span>{{ $cert }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
</section>

<!-- Medical Team Preview -->
@if($doctors->isNotEmpty())
<section class="py-16 bg-surface-soft border-t border-slate-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-navy">Our Medical Team</h2>
                <p class="text-sm text-slate-600 mt-1">Experienced consultants committed to patient care.</p>
            </div>
            <a href="{{ route('doctors.index') }}" class="btn-secondary">View All Doctors</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($doctors as $doctor)
                @include('components.doctor-card', ['doctor' => $doctor])
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Contact CTA -->
<section class="py-14 bg-brand-navy text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-6">
        <div>
            <h2 class="text-2xl font-extrabold">Need Consultation or Emergency Support?</h2>
            <p class="text-sm text-slate-200 mt-1">Call our 24x7 desk at {{ $hospital->emergency_phone }} or submit an appointment enquiry online.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('contact') }}" class="btn-secondary !bg-white !text-brand-navy">Contact Us</a>
            <a href="{{ route('appointment.create') }}" class="btn-green">Appointment Enquiry</a>
        </div>
    </div>
</section>
@endsection
