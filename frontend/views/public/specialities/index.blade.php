@extends('layouts.app')

@php
    $breadcrumbs = [['label' => 'Medical Specialities', 'url' => route('specialities.index')]];
@endphp

@section('content')
<section class="bg-gradient-to-br from-brand-navy via-brand-navy-light to-brand-navy text-white py-12 sm:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
        <div class="text-slate-300 [&_a]:text-slate-200 [&_span]:text-white">
            @include('components.breadcrumbs', ['items' => $breadcrumbs])
        </div>
        <h1 class="text-3xl sm:text-4xl font-extrabold">Our Medical Specialities</h1>
        <p class="text-sm sm:text-base text-slate-200 max-w-2xl">
            Explore clinical departments available at {{ $hospital->hospital_name }} with dedicated consultants and diagnostic support.
        </p>
    </div>
</section>

<section class="py-14 bg-surface-soft">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($specialities as $speciality)
                @include('components.speciality-card', ['speciality' => $speciality])
            @endforeach
        </div>
    </div>
</section>
@endsection
