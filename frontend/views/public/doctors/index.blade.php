@extends('layouts.app')

@php
    $breadcrumbs = [['label' => 'Our Doctors', 'url' => route('doctors.index')]];
@endphp

@section('content')
<section class="bg-gradient-to-br from-brand-navy via-brand-navy-light to-brand-navy text-white py-12 sm:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
        <div class="text-slate-300 [&_a]:text-slate-200 [&_span]:text-white">
            @include('components.breadcrumbs', ['items' => $breadcrumbs])
        </div>
        <h1 class="text-3xl sm:text-4xl font-extrabold">Our Medical Specialists &amp; Doctors</h1>
        <p class="text-sm sm:text-base text-slate-200 max-w-2xl">
            Browse qualified doctors across specialities, check OPD schedules and fees, and send an appointment enquiry.
        </p>
    </div>
</section>

<section class="py-12 sm:py-16 bg-surface-soft">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <!-- Search & Filter Bar -->
        <form method="GET" action="{{ route('doctors.index') }}" class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            <div class="md:col-span-5">
                <label for="q" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Search Doctor</label>
                <div class="relative">
                    <i data-lucide="search" class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
                    <input type="text" id="q" name="q" value="{{ $search }}"
                           placeholder="Name, qualification (e.g. MBBS, MD)..."
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-navy/20 focus:border-brand-navy">
                </div>
            </div>

            <div class="md:col-span-4">
                <label for="speciality" class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1.5">Filter by Speciality</label>
                <select id="speciality" name="speciality"
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-brand-navy/20 focus:border-brand-navy">
                    <option value="">All Specialities</option>
                    @foreach($specialities as $spec)
                        <option value="{{ $spec->slug }}" @selected($selectedSpeciality === $spec->slug)>{{ $spec->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-3 flex gap-2">
                <button type="submit" class="btn-primary flex-1 !py-2.5">
                    <i data-lucide="filter" class="w-4 h-4"></i>
                    <span>Apply</span>
                </button>
                @if($search !== '' || $selectedSpeciality !== '')
                    <a href="{{ route('doctors.index') }}" class="btn-secondary !py-2.5">Reset</a>
                @endif
            </div>
        </form>

        @if($doctors->isEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center space-y-3">
                <i data-lucide="user-x" class="w-12 h-12 text-slate-300 mx-auto"></i>
                <h2 class="text-lg font-bold text-brand-navy">No Doctors Found</h2>
                <p class="text-sm text-slate-500">Try clearing your search filter or viewing all available specialities.</p>
                <a href="{{ route('doctors.index') }}" class="btn-primary inline-flex">View All Doctors</a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($doctors as $doctor)
                    @include('components.doctor-card', ['doctor' => $doctor])
                @endforeach
            </div>

            <div class="pt-4">
                {{ $doctors->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
