@extends('layouts.app')

@php
    $breadcrumbs = [['label' => 'Contact Us', 'url' => route('contact')]];
@endphp

@section('content')
<section class="bg-gradient-to-br from-brand-navy via-brand-navy-light to-brand-navy text-white py-12 sm:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-3">
        <div class="text-slate-300 [&_a]:text-slate-200 [&_span]:text-white">
            @include('components.breadcrumbs', ['items' => $breadcrumbs])
        </div>
        <h1 class="text-3xl sm:text-4xl font-extrabold">Contact {{ $hospital->hospital_name }}</h1>
        <p class="text-sm sm:text-base text-slate-200 max-w-2xl">
            Reach our 24x7 emergency desk, OPD reception, or send us your question using the enquiry form below.
        </p>
    </div>
</section>

<section class="py-12 sm:py-16 bg-surface-soft">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Contact Information -->
        <div class="lg:col-span-5 space-y-5">
            <div class="hospital-card p-6 sm:p-7 space-y-5">
                <h2 class="text-xl font-extrabold text-brand-navy">Hospital Helpdesk &amp; Location</h2>

                <div class="space-y-4 text-sm">
                    <div class="flex items-start gap-3.5">
                        <span class="w-10 h-10 rounded-xl bg-red-50 text-brand-red flex items-center justify-center shrink-0">
                            <i data-lucide="siren" class="w-5 h-5"></i>
                        </span>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">24x7 Emergency Number</p>
                            <a href="tel:{{ preg_replace('/\s+/', '', $hospital->emergency_phone) }}" class="text-base font-extrabold text-brand-red hover:underline">
                                {{ $hospital->emergency_phone }}
                            </a>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5">
                        <span class="w-10 h-10 rounded-xl bg-blue-50 text-brand-navy flex items-center justify-center shrink-0">
                            <i data-lucide="phone" class="w-5 h-5"></i>
                        </span>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">OPD &amp; Reception Contact</p>
                            <a href="tel:{{ preg_replace('/\s+/', '', $hospital->primary_phone) }}" class="font-bold text-brand-navy hover:underline block">
                                {{ $hospital->primary_phone }}
                            </a>
                            @if($hospital->secondary_phone)
                                <a href="tel:{{ preg_replace('/\s+/', '', $hospital->secondary_phone) }}" class="text-slate-600 hover:underline block">
                                    {{ $hospital->secondary_phone }}
                                </a>
                            @endif
                        </div>
                    </div>

                    @if($hospital->email)
                        <div class="flex items-start gap-3.5">
                            <span class="w-10 h-10 rounded-xl bg-emerald-50 text-brand-green flex items-center justify-center shrink-0">
                                <i data-lucide="mail" class="w-5 h-5"></i>
                            </span>
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Email Address</p>
                                <a href="mailto:{{ $hospital->email }}" class="font-semibold text-brand-navy hover:underline">{{ $hospital->email }}</a>
                            </div>
                        </div>
                    @endif

                    <div class="flex items-start gap-3.5">
                        <span class="w-10 h-10 rounded-xl bg-slate-100 text-brand-navy flex items-center justify-center shrink-0">
                            <i data-lucide="map-pin" class="w-5 h-5"></i>
                        </span>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Hospital Address</p>
                            <p class="text-slate-700 leading-relaxed">
                                {{ $hospital->address }}@if($hospital->city), {{ $hospital->city }}@endif @if($hospital->state), {{ $hospital->state }}@endif @if($hospital->pincode)- {{ $hospital->pincode }}@endif
                            </p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5">
                        <span class="w-10 h-10 rounded-xl bg-slate-100 text-brand-navy flex items-center justify-center shrink-0">
                            <i data-lucide="clock" class="w-5 h-5"></i>
                        </span>
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Working Hours &amp; OPD Timings</p>
                            <p class="text-slate-700">{{ $hospital->working_hours ?: 'Emergency: 24x7 Open' }}</p>
                            @if($hospital->opd_timings_summary)
                                <p class="text-xs text-slate-500 mt-0.5">OPD: {{ $hospital->opd_timings_summary }}</p>
                            @endif
                        </div>
                    </div>
                </div>

                @if($hospital->whatsapp_url)
                    <div class="pt-3 border-t border-slate-100">
                        <a href="{{ $hospital->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="btn-green w-full">
                            <i data-lucide="message-circle" class="w-4 h-4"></i>
                            <span>Chat on WhatsApp Helpdesk</span>
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Contact Enquiry Form -->
        <div class="lg:col-span-7">
            <div class="hospital-card p-6 sm:p-8 space-y-6">
                <div>
                    <h2 class="text-xl sm:text-2xl font-extrabold text-brand-navy">Send Us a Message</h2>
                    <p class="text-sm text-slate-500 mt-1">Have a question about departments, OPD timings, or hospital services? Fill out the form below.</p>
                </div>

                @if(session('contact_success'))
                    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm flex items-start gap-3">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-brand-green shrink-0 mt-0.5"></i>
                        <div>
                            <p class="font-bold">Enquiry Received</p>
                            <p>{{ session('contact_success') }}</p>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="full_name" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Full Name *</label>
                            <input type="text" id="full_name" name="full_name" value="{{ old('full_name') }}" required
                                   placeholder="Enter your full name"
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-navy/20 focus:border-brand-navy">
                            @error('full_name')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="mobile_number" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Mobile Number *</label>
                            <input type="tel" id="mobile_number" name="mobile_number" value="{{ old('mobile_number') }}" required
                                   placeholder="e.g. +91 98765 43210"
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-navy/20 focus:border-brand-navy">
                            @error('mobile_number')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Email Address</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   placeholder="Optional email address"
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-navy/20 focus:border-brand-navy">
                            @error('email')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="subject" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Subject *</label>
                            <input type="text" id="subject" name="subject" value="{{ old('subject') }}" required
                                   placeholder="Reason for contacting"
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-navy/20 focus:border-brand-navy">
                            @error('subject')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label for="message" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Message *</label>
                        <textarea id="message" name="message" rows="4" required
                                  placeholder="Write your enquiry details here..."
                                  class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-navy/20 focus:border-brand-navy">{{ old('message') }}</textarea>
                        @error('message')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="btn-primary w-full sm:w-auto">
                        <i data-lucide="send" class="w-4 h-4"></i>
                        <span>Submit Contact Enquiry</span>
                    </button>
                </form>
            </div>
        </div>
    </div>

    @if($hospital->google_maps_embed_url)
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10">
            <div class="bg-white p-3 rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                <iframe src="{{ $hospital->google_maps_embed_url }}"
                        title="{{ $hospital->hospital_name }} Location Map"
                        class="w-full h-80 rounded-xl border-0"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    @endif
</section>
@endsection
