@extends('layouts.app')

@php
    $breadcrumbs = [['label' => 'Photo Gallery', 'url' => route('gallery')]];
@endphp

@section('content')
<section class="bg-gradient-to-br from-brand-navy via-brand-navy-light to-brand-navy text-white py-12 sm:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
        <div class="text-slate-300 [&_a]:text-slate-200 [&_span]:text-white">
            @include('components.breadcrumbs', ['items' => $breadcrumbs])
        </div>
        <h1 class="text-3xl sm:text-4xl font-extrabold">Hospital Photo Gallery</h1>
        <p class="text-sm sm:text-base text-slate-200 max-w-2xl">
            Explore our hospital campus, clinical departments, patient rooms, medical equipment, and healthcare team.
        </p>
    </div>
</section>

<section class="py-12 sm:py-16 bg-surface-soft"
         x-data="{
             lightboxOpen: false,
             activeImage: '',
             activeTitle: '',
             activeCategory: '',
             activeCaption: '',
             open(img, title, cat, caption) {
                 this.activeImage = img;
                 this.activeTitle = title;
                 this.activeCategory = cat;
                 this.activeCaption = caption || '';
                 this.lightboxOpen = true;
             }
         }"
         @keydown.escape.window="lightboxOpen = false">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        <!-- Category Filters -->
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('gallery') }}"
               class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold {{ $selectedCategory === '' ? 'bg-brand-navy text-white' : 'bg-white text-slate-700 border border-slate-200' }}">
                All Photos
            </a>
            @foreach($categories as $cat)
                <a href="{{ route('gallery', ['category' => $cat]) }}"
                   class="px-4 py-2 rounded-full text-xs sm:text-sm font-semibold {{ $selectedCategory === $cat ? 'bg-brand-navy text-white' : 'bg-white text-slate-700 border border-slate-200' }}">
                    {{ $cat }}
                </a>
            @endforeach
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">
            @foreach($galleries as $item)
                <button type="button"
                        @click="open('{{ $item->image_url }}', @js($item->title), @js($item->category), @js($item->caption))"
                        class="hospital-card overflow-hidden text-left group cursor-pointer">
                    <div class="aspect-[4/3] bg-slate-100 overflow-hidden">
                        <img src="{{ $item->image_url }}"
                             alt="{{ $item->alt_text ?: $item->title }}"
                             loading="lazy"
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                    </div>
                    <div class="p-4">
                        <span class="text-[11px] font-semibold uppercase tracking-wider text-brand-green">{{ $item->category }}</span>
                        <h2 class="text-sm font-bold text-brand-navy mt-0.5">{{ $item->title }}</h2>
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
            <div class="p-5 bg-white">
                <p class="text-xs font-semibold uppercase tracking-wider text-brand-green" x-text="activeCategory"></p>
                <p class="text-lg font-bold text-brand-navy" x-text="activeTitle"></p>
                <p class="text-sm text-slate-600 mt-1" x-show="activeCaption" x-text="activeCaption"></p>
            </div>
        </div>
    </div>
</section>
@endsection
