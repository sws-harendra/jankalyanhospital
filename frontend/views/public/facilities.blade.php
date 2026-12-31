@extends('layouts.app')

@php
    $breadcrumbs = [['label' => 'Hospital Facilities', 'url' => route('facilities')]];
@endphp

@section('content')
<section class="bg-gradient-to-br from-brand-navy via-brand-navy-light to-brand-navy text-white py-12 sm:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
        <div class="text-slate-300 [&_a]:text-slate-200 [&_span]:text-white">
            @include('components.breadcrumbs', ['items' => $breadcrumbs])
        </div>
        <h1 class="text-3xl sm:text-4xl font-extrabold">Hospital Infrastructure &amp; Facilities</h1>
        <p class="text-sm sm:text-base text-slate-200 max-w-2xl">
            Clean, accessible, and well-equipped medical infrastructure supporting outpatient, inpatient, and 24x7 critical care.
        </p>
    </div>
</section>

<section class="py-14 bg-surface-soft">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($facilities as $facility)
                <article class="hospital-card overflow-hidden flex flex-col">
                    <div class="relative aspect-[16/10] bg-slate-100 overflow-hidden">
                        @if($facility->image_url)
                            <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" loading="lazy" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-brand-navy/30">
                                <i data-lucide="{{ $facility->icon_name ?: 'building-2' }}" class="w-14 h-14"></i>
                            </div>
                        @endif
                        @if($facility->is_24x7)
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full text-xs font-bold bg-brand-green text-white">24x7 Open</span>
                        @endif
                    </div>
                    <div class="p-6 flex-1 flex flex-col space-y-2">
                        <span class="text-xs font-semibold uppercase tracking-wider text-brand-green">{{ $facility->category }}</span>
                        <h2 class="text-xl font-bold text-brand-navy">{{ $facility->name }}</h2>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $facility->short_description }}</p>
                        @if($facility->full_description)
                            <p class="text-xs text-slate-500 pt-2 border-t border-slate-100 leading-relaxed">{{ $facility->full_description }}</p>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
