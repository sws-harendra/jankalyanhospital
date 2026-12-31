@extends('layouts.admin')

@section('title', $service->exists ? 'Edit Service' : 'Add Service')
@section('header', $service->exists ? 'Edit Service: ' . $service->name : 'Add Hospital Service')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 max-w-3xl">
    <form method="POST" action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @if($service->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Service Name *</label>
                <input type="text" name="name" value="{{ old('name', $service->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Related Speciality</label>
                <select name="speciality_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm bg-white">
                    <option value="">-- General / Hospital-wide --</option>
                    @foreach($specialities as $spec)
                        <option value="{{ $spec->id }}" @selected((int) old('speciality_id', $service->speciality_id) === $spec->id)>{{ $spec->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Short Description *</label>
            <textarea name="short_description" rows="2" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('short_description', $service->short_description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Full Description</label>
            <textarea name="full_description" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('full_description', $service->full_description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Benefits / Key Highlights (One per line)</label>
            <textarea name="benefits_text" rows="4" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('benefits_text', implode("\n", $service->benefits ?? [])) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Lucide Icon Name *</label>
                <input type="text" name="icon_name" value="{{ old('icon_name', $service->icon_name ?: 'heart-pulse') }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Sort Order *</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order ?? 0) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Service Image</label>
            @if($service->image_url)
                <img src="{{ $service->image_url }}" alt="{{ $service->name }}" class="w-36 h-24 object-cover rounded-xl mb-2 border border-slate-200">
            @endif
            <input type="file" name="image" accept="image/*" class="text-xs text-slate-600">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">SEO Title</label>
                <input type="text" name="seo_title" value="{{ old('seo_title', $service->seo_title) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">URL Slug</label>
                <input type="text" name="slug" value="{{ old('slug', $service->slug) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">SEO Meta Description</label>
            <input type="text" name="seo_description" value="{{ old('seo_description', $service->seo_description) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
        </div>

        <div class="flex flex-wrap gap-6">
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_emergency_24x7" value="1" @checked(old('is_emergency_24x7', $service->is_emergency_24x7)) class="rounded border-slate-300">
                <span>24x7 Emergency Service</span>
            </label>
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $service->is_featured)) class="rounded border-slate-300">
                <span>Featured on Homepage</span>
            </label>
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $service->is_published)) class="rounded border-slate-300">
                <span>Published</span>
            </label>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary">Save Service</button>
            <a href="{{ route('admin.services.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
