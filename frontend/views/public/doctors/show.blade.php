@extends('layouts.app')

@php
    $primarySpec = $doctor->primary_speciality;
    $breadcrumbs = [
        ['label' => 'Doctors', 'url' => route('doctors.index')],
        ['label' => $doctor->name, 'url' => route('doctors.show', $doctor->slug)],
    ];
    $metaTitle = $doctor->seo_title ?: "{$doctor->name} - {$doctor->qualification} | {$hospital->hospital_name}";
    $metaDescription = $doctor->seo_description ?: "Consult {$doctor->name} ({$doctor->qualification}) at {$hospital->hospital_name}. OPD Timings: {$doctor->opd_timing}, Days: {$doctor->available_days}.";
    $extraSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Physician',
        'name' => $doctor->name,
        'medicalSpecialty' => $primarySpec?->name,
        'image' => $doctor->photo_url,
        'worksFor' => [
            '@type' => 'Hospital',
            'name' => $hospital->hospital_name,
        ],
    ];
@endphp

@section('content')
<section class="bg-surface-soft border-b border-slate-200 py-8 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        @include('components.breadcrumbs', ['items' => $breadcrumbs])

        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8 lg:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-4">
                <div class="aspect-[4/4] rounded-2xl overflow-hidden bg-slate-100 border border-slate-200">
                    @if($doctor->photo_url)
                        <img src="{{ $doctor->photo_url }}" alt="{{ $doctor->name }}" class="w-full h-full object-cover object-top">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-brand-navy/30">
                            <i data-lucide="user-round" class="w-24 h-24"></i>
                        </div>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-8 space-y-5">
                <div class="flex flex-wrap items-center gap-2">
                    @foreach($doctor->specialities as $spec)
                        <a href="{{ route('specialities.show', $spec->slug) }}"
                           class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-brand-green border border-emerald-200 hover:bg-emerald-100 transition-colors">
                            <i data-lucide="{{ $spec->icon_name ?: 'stethoscope' }}" class="w-3.5 h-3.5"></i>
                            <span>{{ $spec->name }}</span>
                        </a>
                    @endforeach
                </div>

                <div>
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-brand-navy">{{ $doctor->name }}</h1>
                    <p class="text-base font-semibold text-brand-green mt-1">{{ $doctor->qualification }}</p>
                    @if($doctor->designation)
                        <p class="text-sm text-slate-500 mt-0.5">{{ $doctor->designation }}</p>
                    @endif
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 pt-2">
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <p class="text-[11px] uppercase tracking-wider text-slate-500 font-semibold">Experience</p>
                        <p class="text-sm font-bold text-brand-navy mt-0.5">{{ $doctor->experience_label ?: ($doctor->experience_years . '+ Years') }}</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <p class="text-[11px] uppercase tracking-wider text-slate-500 font-semibold">OPD Charges</p>
                        <p class="text-sm font-bold text-brand-green mt-0.5">{{ $doctor->opd_fee ?: 'Contact Helpdesk' }}</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <p class="text-[11px] uppercase tracking-wider text-slate-500 font-semibold">Available Days</p>
                        <p class="text-sm font-bold text-brand-navy mt-0.5">{{ $doctor->available_days ?: 'Mon - Sat' }}</p>
                    </div>
                    <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                        <p class="text-[11px] uppercase tracking-wider text-slate-500 font-semibold">OPD Timings</p>
                        <p class="text-sm font-bold text-brand-navy mt-0.5">{{ $doctor->opd_timing ?: 'By Schedule' }}</p>
                    </div>
                </div>

                @if($doctor->languages || $doctor->registration_number)
                    <div class="flex flex-wrap gap-6 text-xs text-slate-600 pt-1">
                        @if($doctor->languages)
                            <span><strong>Languages:</strong> {{ $doctor->languages }}</span>
                        @endif
                        @if($doctor->registration_number)
                            <span><strong>Reg. No.:</strong> {{ $doctor->registration_number }}</span>
                        @endif
                    </div>
                @endif

                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="{{ route('appointment.create', ['doctor' => $doctor->id, 'speciality' => $primarySpec?->id]) }}" class="btn-primary">
                        <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                        <span>Send Appointment Enquiry</span>
                    </a>
                    <a href="tel:{{ preg_replace('/\s+/', '', $hospital->primary_phone) }}" class="btn-secondary">
                        <i data-lucide="phone" class="w-4 h-4"></i>
                        <span>Call OPD Desk: {{ $hospital->primary_phone }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
        <div class="lg:col-span-7 space-y-6">
            @if($doctor->bio)
                <div class="hospital-card p-6 sm:p-8 space-y-3">
                    <h2 class="text-xl font-extrabold text-brand-navy">About {{ $doctor->name }}</h2>
                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed whitespace-pre-line">{{ $doctor->bio }}</p>
                </div>
            @endif
        </div>

        <div class="lg:col-span-5 space-y-6">
            @if($doctor->schedules->isNotEmpty())
                <div class="hospital-card p-6 space-y-4">
                    <h2 class="text-lg font-extrabold text-brand-navy flex items-center gap-2">
                        <i data-lucide="clock" class="w-5 h-5 text-brand-green"></i>
                        <span>Weekly OPD Schedule</span>
                    </h2>
                    <div class="divide-y divide-slate-100 text-sm">
                        @foreach($doctor->schedules as $schedule)
                            <div class="py-2.5 flex items-center justify-between gap-2">
                                <div>
                                    <span class="font-semibold text-brand-navy">{{ $schedule->day_of_week }}</span>
                                    @if($schedule->session_label)
                                        <span class="text-xs text-slate-400 ml-1">({{ $schedule->session_label }})</span>
                                    @endif
                                </div>
                                <span class="text-slate-600 font-medium">{{ $schedule->start_time }} - {{ $schedule->end_time }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</section>

@if($relatedDoctors->isNotEmpty())
<section class="py-12 bg-surface-soft border-t border-slate-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-extrabold text-brand-navy mb-6">Other Specialist Doctors</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($relatedDoctors as $relDoc)
                @include('components.doctor-card', ['doctor' => $relDoc])
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
