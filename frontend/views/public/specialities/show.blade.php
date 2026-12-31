@extends('layouts.app')

@php
    $breadcrumbs = [
        ['label' => 'Specialities', 'url' => route('specialities.index')],
        ['label' => $speciality->name, 'url' => route('specialities.show', $speciality->slug)],
    ];
    $metaTitle = $speciality->seo_title ?: "{$speciality->name} Department | {$hospital->hospital_name}";
    $metaDescription = $speciality->seo_description ?: $speciality->short_description;
    $extraSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'MedicalSpecialty',
        'name' => $speciality->name,
        'description' => $speciality->short_description,
    ];
@endphp

@section('content')
<section class="bg-gradient-to-br from-brand-navy via-brand-navy-light to-brand-navy text-white py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
        <div class="text-slate-300 [&_a]:text-slate-200 [&_span]:text-white">
            @include('components.breadcrumbs', ['items' => $breadcrumbs])
        </div>
        <div class="flex items-center gap-3">
            <span class="w-12 h-12 rounded-2xl bg-white/10 text-emerald-300 flex items-center justify-center">
                <i data-lucide="{{ $speciality->icon_name ?: 'stethoscope' }}" class="w-6 h-6"></i>
            </span>
            <h1 class="text-3xl sm:text-4xl font-extrabold">{{ $speciality->name }}</h1>
        </div>
        <p class="text-base text-slate-200 max-w-3xl">{{ $speciality->short_description }}</p>
        <div class="pt-2">
            <a href="{{ route('appointment.create', ['speciality' => $speciality->id]) }}" class="btn-green">
                <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                <span>Enquire for {{ $speciality->name }}</span>
            </a>
        </div>
    </div>
</section>

<section class="py-14 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10">
        <div class="lg:col-span-8 space-y-8">
            @if($speciality->image_url)
                <div class="rounded-3xl overflow-hidden border border-slate-200 aspect-[16/9] bg-slate-100">
                    <img src="{{ $speciality->image_url }}" alt="{{ $speciality->name }}" class="w-full h-full object-cover">
                </div>
            @endif

            @if($speciality->full_description)
                <div class="space-y-3">
                    <h2 class="text-2xl font-extrabold text-brand-navy">Department Overview</h2>
                    <p class="text-base text-slate-600 leading-relaxed whitespace-pre-line">{{ $speciality->full_description }}</p>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @if(!empty($speciality->conditions_treated))
                    <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200">
                        <h3 class="text-lg font-bold text-brand-navy mb-3">Conditions Managed</h3>
                        <ul class="space-y-2">
                            @foreach($speciality->conditions_treated as $cond)
                                <li class="flex items-start gap-2 text-sm text-slate-700">
                                    <i data-lucide="check" class="w-4 h-4 text-brand-green shrink-0 mt-0.5"></i>
                                    <span>{{ $cond }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(!empty($speciality->procedures_offered))
                    <div class="p-6 rounded-2xl bg-emerald-50/50 border border-emerald-200/70">
                        <h3 class="text-lg font-bold text-brand-navy mb-3">Care &amp; Procedures</h3>
                        <ul class="space-y-2">
                            @foreach($speciality->procedures_offered as $proc)
                                <li class="flex items-start gap-2 text-sm text-slate-700">
                                    <i data-lucide="check-circle-2" class="w-4 h-4 text-brand-green shrink-0 mt-0.5"></i>
                                    <span>{{ $proc }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>

        <aside class="lg:col-span-4 space-y-6">
            <div class="hospital-card p-6 space-y-4">
                <h3 class="text-lg font-extrabold text-brand-navy">Other Specialities</h3>
                <ul class="space-y-2">
                    @foreach($otherSpecialities as $other)
                        <li>
                            <a href="{{ route('specialities.show', $other->slug) }}"
                               class="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-slate-50 hover:bg-brand-navy hover:text-white text-sm font-medium text-slate-700 transition-colors">
                                <span>{{ $other->name }}</span>
                                <i data-lucide="chevron-right" class="w-4 h-4"></i>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </aside>
    </div>
</section>

@if($speciality->doctors->isNotEmpty())
<section class="py-14 bg-surface-soft border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-extrabold text-brand-navy mb-6">Specialists in {{ $speciality->name }}</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($speciality->doctors as $doctor)
                @include('components.doctor-card', ['doctor' => $doctor])
            @endforeach
        </div>
    </div>
</section>
@endif

@if($speciality->services->isNotEmpty())
<section class="py-14 bg-white border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-extrabold text-brand-navy mb-6">Related Clinical Services</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($speciality->services as $service)
                @include('components.service-card', ['service' => $service])
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
