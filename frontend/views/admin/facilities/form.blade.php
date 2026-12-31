@extends('layouts.admin')

@section('title', $facility->exists ? 'Edit Facility' : 'Add Facility')
@section('header', $facility->exists ? 'Edit Facility: ' . $facility->name : 'Add Hospital Facility')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 max-w-3xl">
    <form method="POST" action="{{ $facility->exists ? route('admin.facilities.update', $facility) : route('admin.facilities.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @if($facility->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Facility Name *</label>
                <input type="text" name="name" value="{{ old('name', $facility->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Category *</label>
                <input type="text" name="category" value="{{ old('category', $facility->category ?: 'Infrastructure') }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Lucide Icon Name *</label>
                <input type="text" name="icon_name" value="{{ old('icon_name', $facility->icon_name ?: 'building-2') }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Sort Order *</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $facility->sort_order ?? 0) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Short Description *</label>
            <textarea name="short_description" rows="2" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('short_description', $facility->short_description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Full Description</label>
            <textarea name="full_description" rows="3" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('full_description', $facility->full_description) }}</textarea>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Photograph</label>
            @if($facility->image_url)
                <img src="{{ $facility->image_url }}" alt="{{ $facility->name }}" class="w-36 h-24 object-cover rounded-xl mb-2 border border-slate-200">
            @endif
            <input type="file" name="image" accept="image/*" class="text-xs text-slate-600">
        </div>

        <div class="flex gap-6">
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_24x7" value="1" @checked(old('is_24x7', $facility->is_24x7)) class="rounded border-slate-300">
                <span>Available 24x7</span>
            </label>
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $facility->is_published)) class="rounded border-slate-300">
                <span>Published</span>
            </label>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary">Save Facility</button>
            <a href="{{ route('admin.facilities.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
