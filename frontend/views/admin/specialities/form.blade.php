@extends('layouts.admin')

@section('title', $speciality->exists ? 'Edit Speciality' : 'Add Speciality')
@section('header', $speciality->exists ? 'Edit Speciality: ' . $speciality->name : 'Add Medical Speciality')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 max-w-3xl">
    <form method="POST" action="{{ $speciality->exists ? route('admin.specialities.update', $speciality) : route('admin.specialities.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @if($speciality->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Speciality Name *</label>
                <input type="text" name="name" value="{{ old('name', $speciality->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Lucide Icon Name *</label>
                <input type="text" name="icon_name" value="{{ old('icon_name', $speciality->icon_name ?: 'stethoscope') }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Short Description *</label>
            <textarea name="short_description" rows="2" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('short_description', $speciality->short_description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Full Description</label>
            <textarea name="full_description" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('full_description', $speciality->full_description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Conditions Treated (One per line)</label>
                <textarea name="conditions_text" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('conditions_text', implode("\n", $speciality->conditions_treated ?? [])) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Procedures Offered (One per line)</label>
                <textarea name="procedures_text" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('procedures_text', implode("\n", $speciality->procedures_offered ?? [])) }}</textarea>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Department Image</label>
            @if($speciality->image_url)
                <img src="{{ $speciality->image_url }}" alt="{{ $speciality->name }}" class="w-32 h-24 object-cover rounded-xl mb-2 border border-slate-200">
            @endif
            <input type="file" name="image" accept="image/*" class="text-xs text-slate-600">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">URL Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $speciality->slug) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">SEO Title</label>
                <input type="text" name="seo_title" value="{{ old('seo_title', $speciality->seo_title) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Sort Order *</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $speciality->sort_order ?? 0) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">SEO Meta Description</label>
            <input type="text" name="seo_description" value="{{ old('seo_description', $speciality->seo_description) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
        </div>

        <div class="flex gap-6">
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $speciality->is_featured)) class="rounded border-slate-300">
                <span>Featured on Homepage</span>
            </label>
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $speciality->is_published)) class="rounded border-slate-300">
                <span>Published</span>
            </label>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary">Save Speciality</button>
            <a href="{{ route('admin.specialities.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
