@extends('layouts.app')

@php
    $breadcrumbs = [
        ['label' => 'Services', 'url' => route('services.index')],
        ['label' => $service->name, 'url' => route('services.show', $service->slug)],
    ];
    $metaTitle = $service->seo_title ?: "{$service->name} | {$hospital->hospital_name}";
    $metaDescription = $service->seo_description ?: $service->short_description;
@endphp

@section('content')
<section class="bg-surface-soft border-b border-slate-200 py-8 sm:py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        @include('components.breadcrumbs', ['items' => $breadcrumbs])

        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden grid grid-cols-1 lg:grid-cols-12">
            <div class="lg:col-span-5 bg-slate-100 aspect-[4/3] lg:aspect-auto">
                @if($service->image_url)
                    <img src="{{ $service->image_url }}" alt="{{ $service->name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full min-h-[260px] flex items-center justify-center text-brand-navy/30">
                        <i data-lucide="{{ $service->icon_name ?: 'heart-pulse' }}" class="w-20 h-20"></i>
                    </div>
                @endif
            </div>
            <div class="lg:col-span-7 p-6 sm:p-10 space-y-4">
                <div class="flex flex-wrap items-center gap-2">
                    @if($service->is_emergency_24x7)
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-red-50 text-brand-red border border-red-200">24x7 Available</span>
                    @endif
                    @if($service->speciality)
                        <a href="{{ route('specialities.show', $service->speciality->slug) }}"
                           class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-brand-green border border-emerald-200">
                            {{ $service->speciality->name }}
                        </a>
                    @endif
                </div>
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-brand-navy">{{ $service->name }}</h1>
                <p class="text-base text-slate-600 leading-relaxed">{{ $service->short_description }}</p>

                <div class="flex flex-wrap gap-3 pt-2">
                    <a href="{{ route('appointment.create', ['speciality' => $service->speciality_id]) }}" class="btn-primary">
                        <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                        <span>Enquire About This Service</span>
                    </a>
                    <a href="tel:{{ preg_replace('/\s+/', '', $hospital->emergency_phone) }}" class="btn-secondary">
                        <i data-lucide="phone-call" class="w-4 h-4"></i>
                        <span>Helpline: {{ $hospital->emergency_phone }}</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10">
        <div class="lg:col-span-8 space-y-8">
            @if($service->full_description)
                <div class="space-y-3">
                    <h2 class="text-2xl font-extrabold text-brand-navy">Service Details</h2>
                    <p class="text-base text-slate-600 leading-relaxed whitespace-pre-line">{{ $service->full_description }}</p>
                </div>
            @endif

            @if(!empty($service->benefits))
                <div class="p-6 sm:p-8 rounded-2xl bg-emerald-50/50 border border-emerald-200/70 space-y-4">
                    <h3 class="text-xl font-bold text-brand-navy">Key Features &amp; Patient Benefits</h3>
                    <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($service->benefits as $benefit)
                            <li class="flex items-start gap-2.5 text-sm text-slate-700">
                                <i data-lucide="check-circle-2" class="w-4 h-4 text-brand-green shrink-0 mt-0.5"></i>
                                <span>{{ $benefit }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <aside class="lg:col-span-4 space-y-6">
            <div class="hospital-card p-6 space-y-4">
                <h3 class="text-lg font-extrabold text-brand-navy">Other Hospital Services</h3>
                <ul class="space-y-2">
                    @foreach($otherServices as $other)
                        <li>
                            <a href="{{ route('services.show', $other->slug) }}"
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

@if($relatedDoctors->isNotEmpty())
<section class="py-12 bg-surface-soft border-t border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-extrabold text-brand-navy mb-6">Related Doctors</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedDoctors as $doctor)
                @include('components.doctor-card', ['doctor' => $doctor])
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
