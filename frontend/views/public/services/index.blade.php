@extends('layouts.app')

@php
    $breadcrumbs = [['label' => 'Medical Services', 'url' => route('services.index')]];
@endphp

@section('content')
<section class="bg-gradient-to-br from-brand-navy via-brand-navy-light to-brand-navy text-white py-12 sm:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
        <div class="text-slate-300 [&_a]:text-slate-200 [&_span]:text-white">
            @include('components.breadcrumbs', ['items' => $breadcrumbs])
        </div>
        <h1 class="text-3xl sm:text-4xl font-extrabold">Hospital Services &amp; Diagnostics</h1>
        <p class="text-sm sm:text-base text-slate-200 max-w-2xl">
            Comprehensive inpatient, outpatient, diagnostic, surgical, and 24x7 emergency healthcare services.
        </p>
    </div>
</section>

<section class="py-12 sm:py-16 bg-surface-soft">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('services.index') }}"
               class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition-colors {{ $selectedSpeciality === '' && !$emergencyOnly ? 'bg-brand-navy text-white' : 'bg-white text-slate-700 border border-slate-200 hover:border-brand-navy' }}">
                All Services
            </a>
            <a href="{{ route('services.index', ['emergency' => 1]) }}"
               class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition-colors {{ $emergencyOnly ? 'bg-brand-red text-white' : 'bg-white text-brand-red border border-red-200 hover:bg-red-50' }}">
                24x7 Emergency Services
            </a>
            @foreach($specialities as $spec)
                <a href="{{ route('services.index', ['speciality' => $spec->slug]) }}"
                   class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold transition-colors {{ $selectedSpeciality === $spec->slug ? 'bg-brand-navy text-white' : 'bg-white text-slate-700 border border-slate-200 hover:border-brand-navy' }}">
                    {{ $spec->name }}
                </a>
            @endforeach
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($services as $service)
                @include('components.service-card', ['service' => $service])
            @endforeach
        </div>
    </div>
</section>
@endsection
