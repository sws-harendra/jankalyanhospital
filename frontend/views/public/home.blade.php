@extends('layouts.app')

@section('content')
@php
    $hero = $sections->get('hero');
    $aboutSec = $sections->get('about');
    $specSec = $sections->get('specialities');
    $docSec = $sections->get('doctors');
    $servSec = $sections->get('services');
    $opdSec = $sections->get('opd_charges');
    $facSec = $sections->get('facilities');
    $whySec = $sections->get('why_choose_us');
    $testSec = $sections->get('testimonials');
    $galSec = $sections->get('gallery');
    $faqSec = $sections->get('faq');
    $ctaSec = $sections->get('cta');

    $heroImage = $hero?->image_url ?? $hospital->hero_image_url;
@endphp

<!-- A. HERO SECTION -->
@if(!$hero || $hero->is_active)
<section class="relative overflow-hidden bg-gradient-to-br from-slate-50 via-white to-emerald-50/40 border-b border-slate-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-red-50 border border-red-200/80 text-brand-red text-xs font-semibold">
                    <span class="w-2 h-2 rounded-full bg-brand-red animate-pulse"></span>
                    <span>{{ $hero?->badge ?: ($hospital->hero_badge ?: '24x7 Emergency & Charitable Multi-Speciality Care') }}</span>
                </div>

                <div class="space-y-3">
                    <p class="text-xs sm:text-sm font-bold uppercase tracking-wider text-brand-green">
                        {{ $hospital->hospital_name }} &bull; {{ $hospital->trust_name }}
                    </p>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-brand-navy tracking-tight leading-[1.14]">
                        {{ $hero?->title ?: ($hospital->hero_heading ?: 'Your Health, Our Priority. Compassionate Care, Advanced Treatment.') }}
                    </h1>
                    <p class="text-base sm:text-lg text-slate-600 leading-relaxed max-w-2xl">
                        {{ $hero?->description ?: ($hospital->hero_subheading ?: 'Serving patients with dedicated emergency care, experienced doctors, modern diagnostics, and transparent OPD services under Jan Kalyan Charitable Trust.') }}
                    </p>
                </div>

                <!-- Emergency Highlight Strip -->
                <div class="flex flex-wrap items-center gap-4 p-4 rounded-2xl bg-white border border-slate-200 shadow-xs max-w-xl">
                    <div class="w-11 h-11 rounded-xl bg-red-50 text-brand-red flex items-center justify-center shrink-0">
                        <i data-lucide="siren" class="w-6 h-6"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">24x7 Emergency Helpline</p>
                        <a href="tel:{{ preg_replace('/\s+/', '', $hospital->emergency_phone) }}"
                           class="text-lg sm:text-xl font-extrabold text-brand-navy hover:text-brand-red transition-colors">
                            {{ $hospital->emergency_phone }}
                        </a>
                    </div>
                    @if($hospital->opd_timings_summary)
                        <div class="text-xs text-slate-500 border-l border-slate-200 pl-4 hidden sm:block">
                            <span class="block font-semibold text-slate-700">OPD Hours</span>
                            <span>{{ $hospital->opd_timings_summary }}</span>
                        </div>
                    @endif
                </div>

                <!-- Primary Action Buttons -->
                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="{{ route('appointment.create') }}" class="btn-primary">
                        <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                        <span>{{ $hero?->primary_button_text ?: 'Appointment Enquiry' }}</span>
                    </a>
                    <a href="{{ route('doctors.index') }}" class="btn-green">
                        <i data-lucide="stethoscope" class="w-4 h-4"></i>
                        <span>View Doctors</span>
                    </a>
                    <a href="{{ route('services.index') }}" class="btn-secondary">
                        <i data-lucide="heart-pulse" class="w-4 h-4"></i>
                        <span>{{ $hero?->secondary_button_text ?: 'Explore Services' }}</span>
                    </a>
                </div>
            </div>

            <!-- Hero Visual -->
            <div class="lg:col-span-5">
                <div class="relative">
                    <div class="rounded-3xl overflow-hidden shadow-2xl shadow-brand-navy/15 border-4 border-white bg-slate-100 aspect-[4/3] lg:aspect-[5/4]">
                        @if($heroImage)
                            <img src="{{ $heroImage }}"
                                 alt="{{ $hospital->hospital_name }}"
                                 class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center p-8 bg-gradient-to-br from-brand-navy to-brand-navy-light text-white text-center">
                                <img src="{{ $hospital->logo_url }}" alt="{{ $hospital->hospital_name }}" class="w-32 h-32 rounded-full bg-white p-1.5 mb-4 shadow-lg">
                                <p class="font-bold text-lg">{{ $hospital->hospital_name }}</p>
                                <p class="text-xs text-emerald-300 mt-1">{{ $hospital->trust_name }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- Trust Floating Card -->
                    <div class="mt-4 sm:mt-0 sm:absolute sm:-bottom-5 sm:-left-5 bg-white rounded-2xl p-4 shadow-xl border border-slate-100 flex items-center gap-3.5 max-w-xs">
                        <img src="{{ $hospital->logo_url }}" alt="Hospital Crest" class="w-12 h-12 rounded-full object-cover border border-slate-200 shrink-0">
                        <div>
                            <p class="text-xs font-bold text-brand-navy">Charitable Trust Hospital</p>
                            <p class="text-[11px] text-slate-500">24x7 Trauma, Emergency, ICU & OPD Services</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- B. HOSPITAL STATISTICS -->
@if($statistics->isNotEmpty())
<section class="bg-brand-navy text-white py-10 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-{{ min(6, max(2, $statistics->count())) }} gap-6">
            @foreach($statistics as $stat)
                <div class="bg-white/5 border border-white/10 rounded-2xl p-5 text-center hover:bg-white/10 transition-colors">
                    <div class="w-10 h-10 mx-auto mb-3 rounded-xl bg-emerald-500/20 text-emerald-300 flex items-center justify-center">
                        <i data-lucide="{{ $stat->icon_name ?: 'activity' }}" class="w-5 h-5"></i>
                    </div>
                    <div class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">{{ $stat->value_text }}</div>
                    <div class="text-xs sm:text-sm font-medium text-slate-200 mt-1">{{ $stat->label }}</div>
                    @if($stat->description)
                        <div class="text-[11px] text-slate-400 mt-1">{{ $stat->description }}</div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- C. ABOUT HOSPITAL OVERVIEW -->
@if(!$aboutSec || $aboutSec->is_active)
<section class="py-16 sm:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
            <div class="lg:col-span-5">
                <div class="relative rounded-3xl overflow-hidden shadow-lg border border-slate-200 aspect-[4/3] bg-slate-100">
                    @if($aboutSec?->image_url)
                        <img src="{{ $aboutSec->image_url }}" alt="{{ $aboutSec->title ?? 'About Hospital' }}" loading="lazy" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-slate-50 p-10">
                            <img src="{{ $hospital->logo_url }}" alt="{{ $hospital->hospital_name }}" class="w-44 h-44 rounded-full shadow-md">
                        </div>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-7 space-y-6">
                <span class="section-badge">
                    <i data-lucide="building-2" class="w-3.5 h-3.5"></i>
                    <span>{{ $aboutSec?->badge ?: 'About Our Hospital' }}</span>
                </span>

                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-brand-navy leading-tight">
                    {{ $aboutSec?->title ?: ('Compassionate Healthcare by ' . $hospital->hospital_name) }}
                </h2>

                <p class="text-base text-slate-600 leading-relaxed">
                    {{ $aboutSec?->description ?: $hospital->about_summary }}
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @if($hospital->mission)
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80">
                            <div class="flex items-center gap-2 font-bold text-brand-navy text-sm mb-1.5">
                                <i data-lucide="target" class="w-4 h-4 text-brand-green"></i>
                                <span>Our Mission</span>
                            </div>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">{{ \Illuminate\Support\Str::limit($hospital->mission, 150) }}</p>
                        </div>
                    @endif
                    @if($hospital->vision)
                        <div class="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-200/70">
                            <div class="flex items-center gap-2 font-bold text-brand-navy text-sm mb-1.5">
                                <i data-lucide="eye" class="w-4 h-4 text-brand-green"></i>
                                <span>Our Vision</span>
                            </div>
                            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">{{ \Illuminate\Support\Str::limit($hospital->vision, 150) }}</p>
                        </div>
                    @endif
                </div>

                @if(!empty($hospital->core_values))
                    <div class="flex flex-wrap gap-2">
                        @foreach(array_slice($hospital->core_values, 0, 5) as $val)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-700">
                                <i data-lucide="check-circle-2" class="w-3.5 h-3.5 text-brand-green"></i>
                                <span>{{ $val }}</span>
                            </span>
                        @endforeach
                    </div>
                @endif

                <div>
                    <a href="{{ route('about') }}" class="btn-primary">
                        <span>Read More About Us</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- D. OUR MEDICAL SPECIALITIES -->
@if((!$specSec || $specSec->is_active) && $specialities->isNotEmpty())
<section class="py-16 sm:py-20 bg-surface-soft border-y border-slate-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div class="space-y-2 max-w-2xl">
                <span class="section-badge">
                    <i data-lucide="stethoscope" class="w-3.5 h-3.5"></i>
                    <span>{{ $specSec?->badge ?: 'Medical Departments' }}</span>
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-navy">
                    {{ $specSec?->title ?: 'Our Medical Specialities' }}
                </h2>
                <p class="text-sm sm:text-base text-slate-600">
                    {{ $specSec?->subtitle ?: 'Dedicated departments staffed by qualified specialists for everyday consultations and emergency care.' }}
                </p>
            </div>
            <a href="{{ route('specialities.index') }}" class="btn-secondary shrink-0">
                <span>View All Specialities</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($specialities as $speciality)
                @include('components.speciality-card', ['speciality' => $speciality])
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- E. OUR DOCTORS -->
@if((!$docSec || $docSec->is_active) && $doctors->isNotEmpty())
<section class="py-16 sm:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div class="space-y-2 max-w-2xl">
                <span class="section-badge">
                    <i data-lucide="user-round-check" class="w-3.5 h-3.5"></i>
                    <span>{{ $docSec?->badge ?: 'Medical Team' }}</span>
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-navy">
                    {{ $docSec?->title ?: 'Meet Our Experienced Doctors' }}
                </h2>
                <p class="text-sm sm:text-base text-slate-600">
                    {{ $docSec?->subtitle ?: 'Qualified consultants available across OPD timings and emergency care.' }}
                </p>
            </div>
            <a href="{{ route('doctors.index') }}" class="btn-secondary shrink-0">
                <span>View All Doctors</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($doctors as $doctor)
                @include('components.doctor-card', ['doctor' => $doctor])
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- F. OUR SERVICES -->
@if((!$servSec || $servSec->is_active) && $services->isNotEmpty())
<section class="py-16 sm:py-20 bg-surface-soft border-y border-slate-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div class="space-y-2 max-w-2xl">
                <span class="section-badge">
                    <i data-lucide="heart-pulse" class="w-3.5 h-3.5"></i>
                    <span>{{ $servSec?->badge ?: 'Healthcare Services' }}</span>
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-navy">
                    {{ $servSec?->title ?: 'Our Clinical & Diagnostic Services' }}
                </h2>
                <p class="text-sm sm:text-base text-slate-600">
                    {{ $servSec?->subtitle ?: 'From 24x7 emergency trauma care to diagnostics, ICU, maternity, and pharmacy under one roof.' }}
                </p>
            </div>
            <a href="{{ route('services.index') }}" class="btn-secondary shrink-0">
                <span>Explore All Services</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($services as $service)
                @include('components.service-card', ['service' => $service])
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- G. OPD CHARGES AND CONSULTATION FEES -->
@if((!$opdSec || $opdSec->is_active) && $opdCharges->isNotEmpty())
<section class="py-16 sm:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
            <div class="space-y-2 max-w-2xl">
                <span class="section-badge">
                    <i data-lucide="indian-rupee" class="w-3.5 h-3.5"></i>
                    <span>{{ $opdSec?->badge ?: 'Transparent Fee Structure' }}</span>
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-navy">
                    {{ $opdSec?->title ?: 'OPD Charges & Consultation Fees' }}
                </h2>
                <p class="text-sm sm:text-base text-slate-600">
                    {{ $opdSec?->subtitle ?: 'Check consultation timings, available days, and OPD charges before your visit.' }}
                </p>
            </div>
            <a href="{{ route('opd-charges') }}" class="btn-secondary shrink-0">
                <span>Full Fee Schedule</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="overflow-x-auto rounded-2xl border border-slate-200 shadow-xs">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-brand-navy text-white">
                    <tr>
                        <th class="px-5 py-3.5 text-left font-semibold">Doctor Name</th>
                        <th class="px-5 py-3.5 text-left font-semibold">Speciality</th>
                        <th class="px-5 py-3.5 text-left font-semibold">Consultation Type</th>
                        <th class="px-5 py-3.5 text-left font-semibold">OPD Charges</th>
                        <th class="px-5 py-3.5 text-left font-semibold">Available Days</th>
                        <th class="px-5 py-3.5 text-left font-semibold">Consultation Timing</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @foreach($opdCharges as $charge)
                        <tr class="hover:bg-slate-50/80 transition-colors">
                            <td class="px-5 py-3.5 font-semibold text-brand-navy whitespace-nowrap">{{ $charge->doctor_name }}</td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $charge->speciality_name }}</td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $charge->consultation_type }}</td>
                            <td class="px-5 py-3.5 font-bold text-brand-green whitespace-nowrap">{{ $charge->opd_charges }}</td>
                            <td class="px-5 py-3.5 text-slate-600">{{ $charge->available_days }}</td>
                            <td class="px-5 py-3.5 text-slate-600 whitespace-nowrap">{{ $charge->consultation_timing }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <p class="mt-4 text-xs sm:text-sm text-slate-500 flex items-center gap-2">
            <i data-lucide="info" class="w-4 h-4 text-brand-navy shrink-0"></i>
            <span>{{ $hospital->opd_fee_note ?: 'Consultation fees and timings are subject to change. Please contact the hospital for the latest information.' }}</span>
        </p>
    </div>
</section>
@endif

<!-- H. HOSPITAL FACILITIES -->
@if((!$facSec || $facSec->is_active) && $facilities->isNotEmpty())
<section class="py-16 sm:py-20 bg-surface-soft border-y border-slate-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div class="space-y-2 max-w-2xl">
                <span class="section-badge">
                    <i data-lucide="hospital" class="w-3.5 h-3.5"></i>
                    <span>{{ $facSec?->badge ?: 'Infrastructure' }}</span>
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-navy">
                    {{ $facSec?->title ?: 'Hospital Facilities & Patient Care Infrastructure' }}
                </h2>
                <p class="text-sm sm:text-base text-slate-600">
                    {{ $facSec?->subtitle ?: 'Designed for patient comfort, safety, rapid emergency response, and hygienic clinical care.' }}
                </p>
            </div>
            <a href="{{ route('facilities') }}" class="btn-secondary shrink-0">
                <span>View All Facilities</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($facilities as $facility)
                <article class="hospital-card overflow-hidden flex flex-col">
                    <div class="relative aspect-[16/10] bg-slate-100 overflow-hidden">
                        @if($facility->image_url)
                            <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" loading="lazy" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-brand-navy/30">
                                <i data-lucide="{{ $facility->icon_name ?: 'building-2' }}" class="w-12 h-12"></i>
                            </div>
                        @endif
                        @if($facility->is_24x7)
                            <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-brand-green text-white">24x7 Available</span>
                        @endif
                    </div>
                    <div class="p-5 flex-1 flex flex-col">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-brand-green mb-1">{{ $facility->category }}</span>
                        <h3 class="text-base font-bold text-brand-navy mb-2">{{ $facility->name }}</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">{{ $facility->short_description }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- I. WHY CHOOSE OUR HOSPITAL -->
@if(!$whySec || $whySec->is_active)
<section class="py-16 sm:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12 space-y-2">
            <span class="section-badge">
                <i data-lucide="shield-check" class="w-3.5 h-3.5"></i>
                <span>{{ $whySec?->badge ?: 'Why Choose Us' }}</span>
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-navy">
                {{ $whySec?->title ?: ('Why Families Trust ' . $hospital->hospital_name) }}
            </h2>
            <p class="text-sm sm:text-base text-slate-600">
                {{ $whySec?->subtitle ?: 'Ethical medical care guided by charitable service values and modern clinical standards.' }}
            </p>
        </div>

        @php
            $pillars = [
                ['icon' => 'user-round-check', 'title' => 'Experienced Medical Professionals', 'desc' => 'Qualified physicians, surgeons, and nursing staff committed to attentive diagnosis and clinical care.'],
                ['icon' => 'heart-handshake', 'title' => 'Patient-Centred Care', 'desc' => 'Every patient and family is treated with dignity, clear communication, and compassionate support.'],
                ['icon' => 'microscope', 'title' => 'Modern Medical Facilities', 'desc' => 'Equipped ICU, operation theatre, digital X-ray, pathology lab, and monitoring infrastructure.'],
                ['icon' => 'sparkles', 'title' => 'Clean & Hygienic Environment', 'desc' => 'Strict sanitation, infection-control protocols, and well-maintained wards and waiting areas.'],
                ['icon' => 'file-check-2', 'title' => 'Transparent Consultation Information', 'desc' => 'Clear OPD schedules, published consultation charges, and helpful front-desk guidance.'],
                ['icon' => 'ambulance', 'title' => '24x7 Emergency Support', 'desc' => 'Round-the-clock emergency casualty ward, ambulance coordination, and critical stabilization care.'],
            ];
        @endphp

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($pillars as $pillar)
                <div class="p-6 rounded-2xl bg-slate-50/70 border border-slate-200/80 hover:bg-white hover:shadow-md transition-all">
                    <div class="w-11 h-11 rounded-xl bg-brand-navy text-white flex items-center justify-center mb-4">
                        <i data-lucide="{{ $pillar['icon'] }}" class="w-5 h-5"></i>
                    </div>
                    <h3 class="text-lg font-bold text-brand-navy mb-2">{{ $pillar['title'] }}</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">{{ $pillar['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- J. PATIENT TESTIMONIALS -->
@if((!$testSec || $testSec->is_active) && $testimonials->isNotEmpty())
<section class="py-16 sm:py-20 bg-surface-soft border-y border-slate-200/70">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-12 space-y-2">
            <span class="section-badge">
                <i data-lucide="message-square-quote" class="w-3.5 h-3.5"></i>
                <span>{{ $testSec?->badge ?: 'Patient Feedback' }}</span>
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-navy">
                {{ $testSec?->title ?: 'Patient Experiences & Testimonials' }}
            </h2>
            <p class="text-sm sm:text-base text-slate-600">
                {{ $testSec?->subtitle ?: 'Feedback shared by patients and families cared for at our hospital.' }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($testimonials as $testimonial)
                <article class="hospital-card p-6 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2 mb-4">
                            @if($testimonial->is_verified && $testimonial->rating)
                                <div class="flex items-center gap-0.5 text-amber-500" aria-label="{{ $testimonial->rating }} out of 5 stars">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i data-lucide="star" class="w-4 h-4 {{ $i <= $testimonial->rating ? 'fill-amber-400 text-amber-400' : 'text-slate-300' }}"></i>
                                    @endfor
                                </div>
                            @else
                                <span class="text-xs font-medium text-slate-400">Patient Feedback</span>
                            @endif

                            @if($testimonial->is_sample_demo)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                    Sample Demo Review
                                </span>
                            @endif
                        </div>

                        <p class="text-sm text-slate-600 leading-relaxed italic">"{{ $testimonial->review }}"</p>
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            @if($testimonial->photo_url)
                                <img src="{{ $testimonial->photo_url }}" alt="{{ $testimonial->patient_name }}" class="w-10 h-10 rounded-full object-cover">
                            @else
                                <div class="w-10 h-10 rounded-full bg-brand-navy/10 text-brand-navy font-bold text-sm flex items-center justify-center">
                                    {{ strtoupper(substr($testimonial->patient_name, 0, 1)) }}
                                </div>
                            @endif
                            <div>
                                <p class="text-sm font-bold text-brand-navy">{{ $testimonial->patient_name }}</p>
                                @if($testimonial->department_or_treatment)
                                    <p class="text-xs text-slate-500">{{ $testimonial->department_or_treatment }}</p>
                                @endif
                            </div>
                        </div>
                        @if($testimonial->review_date)
                            <span class="text-xs text-slate-400">{{ $testimonial->review_date->format('M Y') }}</span>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- K. PHOTO GALLERY WITH LIGHTBOX -->
@if((!$galSec || $galSec->is_active) && $galleries->isNotEmpty())
<section class="py-16 sm:py-20 bg-white"
         x-data="{
             lightboxOpen: false,
             activeImage: '',
             activeTitle: '',
             activeCategory: '',
             open(img, title, cat) {
                 this.activeImage = img;
                 this.activeTitle = title;
                 this.activeCategory = cat;
                 this.lightboxOpen = true;
             }
         }"
         @keydown.escape.window="lightboxOpen = false">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10">
            <div class="space-y-2 max-w-2xl">
                <span class="section-badge">
                    <i data-lucide="images" class="w-3.5 h-3.5"></i>
                    <span>{{ $galSec?->badge ?: 'Campus & Facilities' }}</span>
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-navy">
                    {{ $galSec?->title ?: 'Hospital Photo Gallery' }}
                </h2>
                <p class="text-sm sm:text-base text-slate-600">
                    {{ $galSec?->subtitle ?: 'A look inside our reception, wards, ICU, operation theatre, diagnostics, and medical teams.' }}
                </p>
            </div>
            <a href="{{ route('gallery') }}" class="btn-secondary shrink-0">
                <span>View Full Gallery</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($galleries as $item)
                <button type="button"
                        @click="open('{{ $item->image_url }}', @js($item->title), @js($item->category))"
                        class="group relative aspect-[4/3] rounded-2xl overflow-hidden bg-slate-100 border border-slate-200 cursor-pointer text-left">
                    <img src="{{ $item->image_url }}"
                         alt="{{ $item->alt_text ?: $item->title }}"
                         loading="lazy"
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-brand-navy/80 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex flex-col justify-end p-4 text-white">
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-emerald-300">{{ $item->category }}</span>
                        <span class="text-sm font-bold leading-snug">{{ $item->title }}</span>
                    </div>
                </button>
            @endforeach
        </div>
    </div>

    <!-- Lightbox Modal -->
    <div x-show="lightboxOpen"
         x-cloak
         x-transition.opacity
         @click.self="lightboxOpen = false"
         class="fixed inset-0 z-50 bg-slate-950/90 backdrop-blur-xs flex items-center justify-center p-4">
        <div class="relative max-w-4xl w-full bg-white rounded-2xl overflow-hidden shadow-2xl">
            <button type="button" @click="lightboxOpen = false" aria-label="Close lightbox"
                    class="absolute top-3 right-3 z-10 w-10 h-10 rounded-full bg-slate-900/75 text-white hover:bg-slate-900 flex items-center justify-center cursor-pointer">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
            <img :src="activeImage" :alt="activeTitle" class="w-full max-h-[75vh] object-contain bg-slate-950">
            <div class="p-4 bg-white flex items-center justify-between gap-4">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-brand-green" x-text="activeCategory"></p>
                    <p class="text-base font-bold text-brand-navy" x-text="activeTitle"></p>
                </div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- L. FAQ SECTION -->
@if((!$faqSec || $faqSec->is_active) && $faqs->isNotEmpty())
<section class="py-16 sm:py-20 bg-surface-soft border-t border-slate-200/70">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-10 space-y-2">
            <span class="section-badge">
                <i data-lucide="help-circle" class="w-3.5 h-3.5"></i>
                <span>{{ $faqSec?->badge ?: 'Patient Information' }}</span>
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-brand-navy">
                {{ $faqSec?->title ?: 'Frequently Asked Questions' }}
            </h2>
            <p class="text-sm sm:text-base text-slate-600">
                {{ $faqSec?->subtitle ?: 'Quick answers about OPD timings, consultation charges, specialities, and emergency care.' }}
            </p>
        </div>

        <div class="space-y-3" x-data="{ openIndex: 0 }">
            @foreach($faqs as $idx => $faq)
                <div class="bg-white rounded-2xl border border-slate-200/90 overflow-hidden">
                    <button type="button"
                            @click="openIndex = openIndex === {{ $idx }} ? null : {{ $idx }}"
                            class="w-full px-5 sm:px-6 py-4 text-left flex items-center justify-between gap-4 cursor-pointer hover:bg-slate-50/80 transition-colors">
                        <span class="font-bold text-sm sm:text-base text-brand-navy">{{ $faq->question }}</span>
                        <span class="w-8 h-8 rounded-full bg-slate-100 text-brand-navy flex items-center justify-center shrink-0 transition-transform"
                              :class="openIndex === {{ $idx }} ? 'rotate-180 bg-brand-navy text-white' : ''">
                            <i data-lucide="chevron-down" class="w-4 h-4"></i>
                        </span>
                    </button>
                    <div x-show="openIndex === {{ $idx }}" x-cloak class="px-5 sm:px-6 pb-5 text-sm text-slate-600 leading-relaxed border-t border-slate-100 pt-3">
                        {{ $faq->answer }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- M. FINAL CTA SECTION -->
@if(!$ctaSec || $ctaSec->is_active)
<section class="py-16 bg-gradient-to-r from-brand-navy via-brand-navy-light to-brand-navy text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl bg-white/5 border border-white/15 p-8 sm:p-12 flex flex-col lg:flex-row items-center justify-between gap-8">
            <div class="space-y-3 text-center lg:text-left max-w-2xl">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-semibold">
                    <i data-lucide="phone-call" class="w-3.5 h-3.5"></i>
                    <span>24x7 Medical & Emergency Helpdesk</span>
                </span>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold">
                    {{ $ctaSec?->title ?: 'Need Medical Assistance? Contact Our Hospital Today.' }}
                </h2>
                <p class="text-sm sm:text-base text-slate-200">
                    {{ $ctaSec?->description ?: 'Reach our emergency desk immediately or send an OPD appointment enquiry for verification by our hospital team.' }}
                </p>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-3 shrink-0">
                <a href="tel:{{ preg_replace('/\s+/', '', $hospital->emergency_phone) }}" class="btn-emergency">
                    <i data-lucide="phone-call" class="w-4 h-4"></i>
                    <span>Call Now</span>
                </a>
                @if($hospital->google_maps_link)
                    <a href="{{ $hospital->google_maps_link }}" target="_blank" rel="noopener noreferrer"
                       class="btn-secondary !bg-white !text-brand-navy">
                        <i data-lucide="map-pin" class="w-4 h-4"></i>
                        <span>Get Directions</span>
                    </a>
                @endif
                <a href="{{ route('appointment.create') }}" class="btn-green">
                    <i data-lucide="send" class="w-4 h-4"></i>
                    <span>Send Enquiry</span>
                </a>
            </div>
        </div>
    </div>
</section>
@endif
@endsection
