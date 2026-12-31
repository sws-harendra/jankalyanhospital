@extends('layouts.admin')

@section('title', $doctor->exists ? 'Edit Doctor' : 'Add Doctor')
@section('header', $doctor->exists ? 'Edit Doctor: ' . $doctor->name : 'Add New Doctor')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 max-w-4xl">
    <form method="POST" action="{{ $doctor->exists ? route('admin.doctors.update', $doctor) : route('admin.doctors.store') }}" enctype="multipart/form-data" class="space-y-5">
        @csrf
        @if($doctor->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Doctor Name *</label>
                <input type="text" name="name" value="{{ old('name', $doctor->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Qualification *</label>
                <input type="text" name="qualification" value="{{ old('qualification', $doctor->qualification) }}" required placeholder="e.g. MBBS, MD (General Medicine)" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Designation</label>
                <input type="text" name="designation" value="{{ old('designation', $doctor->designation) }}" placeholder="e.g. Senior Consultant" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Experience Years *</label>
                <input type="number" name="experience_years" value="{{ old('experience_years', $doctor->experience_years ?? 5) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Experience Display Label</label>
                <input type="text" name="experience_label" value="{{ old('experience_label', $doctor->experience_label) }}" placeholder="e.g. 12+ Years Experience" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">OPD Consultation Fee</label>
                <input type="text" name="opd_fee" value="{{ old('opd_fee', $doctor->opd_fee) }}" placeholder="e.g. ₹200 (Configurable)" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Consultation Type *</label>
                <input type="text" name="consultation_type" value="{{ old('consultation_type', $doctor->consultation_type ?: 'OPD Consultation') }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Available Days</label>
                <input type="text" name="available_days" value="{{ old('available_days', $doctor->available_days) }}" placeholder="Mon - Sat" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">OPD Timing</label>
                <input type="text" name="opd_timing" value="{{ old('opd_timing', $doctor->opd_timing) }}" placeholder="10:00 AM - 02:00 PM" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Languages Spoken</label>
                <input type="text" name="languages" value="{{ old('languages', $doctor->languages) }}" placeholder="Hindi, English" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
        </div>

        <!-- Specialities Assignment -->
        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-3">
            <label class="block text-xs font-semibold uppercase text-slate-600">Assign Specialities * (Select at least one)</label>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                @foreach($specialities as $spec)
                    <label class="flex items-center gap-2 text-xs sm:text-sm text-slate-700 bg-white px-3 py-2 rounded-lg border border-slate-200">
                        <input type="checkbox" name="speciality_ids[]" value="{{ $spec->id }}"
                               @checked(in_array($spec->id, old('speciality_ids', $selectedSpecialities)))
                               class="rounded border-slate-300 text-brand-navy">
                        <span>{{ $spec->name }}</span>
                    </label>
                @endforeach
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Primary Speciality</label>
                <select name="primary_speciality_id" class="w-full sm:w-1/2 px-3.5 py-2 rounded-xl border border-slate-200 text-sm bg-white">
                    <option value="">Auto (First Selected)</option>
                    @foreach($specialities as $spec)
                        <option value="{{ $spec->id }}" @selected((int) old('primary_speciality_id', $doctor->primary_speciality?->id) === $spec->id)>{{ $spec->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Doctor Photograph</label>
            @if($doctor->photo_url)
                <img src="{{ $doctor->photo_url }}" alt="{{ $doctor->name }}" class="w-24 h-24 rounded-xl object-cover object-top mb-2 border border-slate-200">
            @endif
            <input type="file" name="photo" accept="image/*" class="text-xs text-slate-600">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Doctor Biography / Profile Summary</label>
            <textarea name="bio" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('bio', $doctor->bio) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Registration Number</label>
                <input type="text" name="registration_number" value="{{ old('registration_number', $doctor->registration_number) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">SEO URL Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $doctor->slug) }}" placeholder="Auto-generated from name" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Sort Order *</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $doctor->sort_order ?? 0) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">SEO Title</label>
                <input type="text" name="seo_title" value="{{ old('seo_title', $doctor->seo_title) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">SEO Meta Description</label>
                <input type="text" name="seo_description" value="{{ old('seo_description', $doctor->seo_description) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
        </div>

        <div class="flex flex-wrap gap-6">
            <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $doctor->is_featured)) class="rounded border-slate-300">
                <span>Featured on Homepage</span>
            </label>
            <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $doctor->is_published)) class="rounded border-slate-300">
                <span>Published (Visible on Website)</span>
            </label>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary">Save Doctor</button>
            <a href="{{ route('admin.doctors.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
