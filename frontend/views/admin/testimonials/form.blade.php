@extends('layouts.admin')

@section('title', $testimonial->exists ? 'Edit Testimonial' : 'Add Testimonial')
@section('header', $testimonial->exists ? 'Edit Testimonial' : 'Add Patient Testimonial')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 max-w-2xl">
    <form method="POST" action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @if($testimonial->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Patient Name *</label>
                <input type="text" name="patient_name" value="{{ old('patient_name', $testimonial->patient_name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Department / Treatment</label>
                <input type="text" name="department_or_treatment" value="{{ old('department_or_treatment', $testimonial->department_or_treatment) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Rating (1-5)</label>
                <input type="number" min="1" max="5" name="rating" value="{{ old('rating', $testimonial->rating) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Review Date</label>
                <input type="date" name="review_date" value="{{ old('review_date', $testimonial->review_date?->format('Y-m-d')) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Review Text *</label>
            <textarea name="review" rows="4" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('review', $testimonial->review) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Patient Photo (Optional)</label>
                <input type="file" name="patient_photo_file" accept="image/*" class="text-xs text-slate-600">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Sort Order *</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
        </div>

        <div class="flex flex-wrap gap-6">
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_approved" value="1" @checked(old('is_approved', $testimonial->is_approved)) class="rounded border-slate-300">
                <span>Approved (Show on Website)</span>
            </label>
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_verified" value="1" @checked(old('is_verified', $testimonial->is_verified)) class="rounded border-slate-300">
                <span>Verified Patient Review (Show Star Rating)</span>
            </label>
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_sample_demo" value="1" @checked(old('is_sample_demo', $testimonial->is_sample_demo)) class="rounded border-slate-300">
                <span>Label as Sample Demo Content</span>
            </label>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary">Save</button>
            <a href="{{ route('admin.testimonials.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
