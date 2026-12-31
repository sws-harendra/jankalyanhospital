@extends('layouts.admin')

@section('title', 'Hospital Settings')
@section('header', 'Hospital Profile, About Us & Website Settings')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <div class="border-b border-slate-200 px-6 pt-4 flex flex-wrap gap-2">
        <a href="{{ route('admin.settings.edit', ['tab' => 'profile']) }}"
           class="px-4 py-2.5 text-sm font-semibold rounded-t-xl border-b-2 {{ $activeTab === 'profile' ? 'border-brand-navy text-brand-navy bg-slate-50' : 'border-transparent text-slate-500' }}">
            Hospital Profile &amp; Contact
        </a>
        <a href="{{ route('admin.settings.edit', ['tab' => 'about']) }}"
           class="px-4 py-2.5 text-sm font-semibold rounded-t-xl border-b-2 {{ $activeTab === 'about' ? 'border-brand-navy text-brand-navy bg-slate-50' : 'border-transparent text-slate-500' }}">
            About Us &amp; Mission
        </a>
        <a href="{{ route('admin.settings.edit', ['tab' => 'website']) }}"
           class="px-4 py-2.5 text-sm font-semibold rounded-t-xl border-b-2 {{ $activeTab === 'website' ? 'border-brand-navy text-brand-navy bg-slate-50' : 'border-transparent text-slate-500' }}">
            Hero, Branding &amp; Social Links
        </a>
    </div>

    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-6">
        @csrf
        @method('PUT')
        <input type="hidden" name="active_tab" value="{{ $activeTab }}">

        <!-- Always preserve required fields across tabs -->
        <div class="{{ $activeTab === 'profile' ? 'space-y-5' : 'hidden' }}">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Hospital Name *</label>
                    <input type="text" name="hospital_name" value="{{ old('hospital_name', $settings->hospital_name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Trust / Organization Name</label>
                    <input type="text" name="trust_name" value="{{ old('trust_name', $settings->trust_name) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">24x7 Emergency Phone *</label>
                    <input type="text" name="emergency_phone" value="{{ old('emergency_phone', $settings->emergency_phone) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Primary OPD Phone *</label>
                    <input type="text" name="primary_phone" value="{{ old('primary_phone', $settings->primary_phone) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Secondary Phone</label>
                    <input type="text" name="secondary_phone" value="{{ old('secondary_phone', $settings->secondary_phone) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">WhatsApp Number</label>
                    <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings->whatsapp_number) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $settings->email) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">OPD Timings Summary</label>
                    <input type="text" name="opd_timings_summary" value="{{ old('opd_timings_summary', $settings->opd_timings_summary) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Working Hours</label>
                    <input type="text" name="working_hours" value="{{ old('working_hours', $settings->working_hours) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Pincode</label>
                    <input type="text" name="pincode" value="{{ old('pincode', $settings->pincode) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">City</label>
                    <input type="text" name="city" value="{{ old('city', $settings->city) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">State</label>
                    <input type="text" name="state" value="{{ old('state', $settings->state) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Full Address *</label>
                <textarea name="address" rows="2" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('address', $settings->address) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Google Maps Direct Link</label>
                    <input type="url" name="google_maps_link" value="{{ old('google_maps_link', $settings->google_maps_link) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Google Maps Embed URL</label>
                    <input type="text" name="google_maps_embed_url" value="{{ old('google_maps_embed_url', $settings->google_maps_embed_url) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>
        </div>

        <div class="{{ $activeTab === 'about' ? 'space-y-5' : 'hidden' }}">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">About Hospital Summary</label>
                <textarea name="about_summary" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('about_summary', $settings->about_summary) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Hospital History</label>
                <textarea name="history" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('history', $settings->history) }}</textarea>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Mission Statement</label>
                    <textarea name="mission" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('mission', $settings->mission) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Vision Statement</label>
                    <textarea name="vision" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('vision', $settings->vision) }}</textarea>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Core Values (One per line)</label>
                    <textarea name="core_values_text" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('core_values_text', implode("\n", $settings->core_values ?? [])) }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Verified Certifications / Registrations (One per line)</label>
                    <textarea name="certifications_text" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('certifications_text', implode("\n", $settings->certifications ?? [])) }}</textarea>
                </div>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Infrastructure Summary</label>
                <textarea name="infrastructure_summary" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('infrastructure_summary', $settings->infrastructure_summary) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Why Choose Us Summary</label>
                <textarea name="why_choose_us_summary" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('why_choose_us_summary', $settings->why_choose_us_summary) }}</textarea>
            </div>
        </div>

        <div class="{{ $activeTab === 'website' ? 'space-y-5' : 'hidden' }}">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Hospital Logo</label>
                    <div class="flex items-center gap-4 mb-2">
                        <img src="{{ $settings->logo_url }}" alt="Current Logo" class="w-16 h-16 rounded-full object-cover border border-slate-200">
                        <input type="file" name="logo" accept="image/*" class="text-xs text-slate-600">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Default Hero Banner Image</label>
                    @if($settings->hero_image_url)
                        <img src="{{ $settings->hero_image_url }}" alt="Hero" class="w-32 h-20 object-cover rounded-lg mb-2 border border-slate-200">
                    @endif
                    <input type="file" name="hero_image_file" accept="image/*" class="text-xs text-slate-600">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Tagline</label>
                    <input type="text" name="tagline" value="{{ old('tagline', $settings->tagline) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Hero Badge</label>
                    <input type="text" name="hero_badge" value="{{ old('hero_badge', $settings->hero_badge) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Hero Heading</label>
                <input type="text" name="hero_heading" value="{{ old('hero_heading', $settings->hero_heading) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Hero Subheading</label>
                <textarea name="hero_subheading" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('hero_subheading', $settings->hero_subheading) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">OPD Fee Disclaimer Note</label>
                <input type="text" name="opd_fee_note" value="{{ old('opd_fee_note', $settings->opd_fee_note) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Footer Description</label>
                <textarea name="footer_description" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('footer_description', $settings->footer_description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Facebook URL</label>
                    <input type="url" name="facebook_url" value="{{ old('facebook_url', $settings->facebook_url) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Instagram URL</label>
                    <input type="url" name="instagram_url" value="{{ old('instagram_url', $settings->instagram_url) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">YouTube URL</label>
                    <input type="url" name="youtube_url" value="{{ old('youtube_url', $settings->youtube_url) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Twitter / X URL</label>
                    <input type="url" name="twitter_url" value="{{ old('twitter_url', $settings->twitter_url) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
                </div>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-100">
            <button type="submit" class="btn-primary">
                <i data-lucide="save" class="w-4 h-4"></i>
                <span>Save Settings</span>
            </button>
        </div>
    </form>
</div>
@endsection
