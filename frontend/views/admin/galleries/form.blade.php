@extends('layouts.admin')

@section('title', $gallery->exists ? 'Edit Gallery Photo' : 'Add Gallery Photo')
@section('header', $gallery->exists ? 'Edit Gallery Photo' : 'Upload Gallery Photo')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 max-w-2xl">
    <form method="POST" action="{{ $gallery->exists ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @if($gallery->exists) @method('PUT') @endif

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Photo Title *</label>
            <input type="text" name="title" value="{{ old('title', $gallery->title) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Category *</label>
                <select name="category" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm bg-white">
                    @foreach(['Hospital Building', 'Doctors', 'Hospital Rooms', 'Departments', 'Medical Facilities', 'Events'] as $cat)
                        <option value="{{ $cat }}" @selected(old('category', $gallery->category) === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Sort Order *</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $gallery->sort_order ?? 0) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Photo File {{ $gallery->exists ? '' : '*' }}</label>
            @if($gallery->image_url)
                <img src="{{ $gallery->image_url }}" alt="{{ $gallery->title }}" class="w-44 h-32 object-cover rounded-xl mb-2 border border-slate-200">
            @endif
            <input type="file" name="image" accept="image/*" {{ $gallery->exists ? '' : 'required' }} class="text-xs text-slate-600">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Alt Text (for SEO &amp; Accessibility)</label>
            <input type="text" name="alt_text" value="{{ old('alt_text', $gallery->alt_text) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Caption</label>
            <input type="text" name="caption" value="{{ old('caption', $gallery->caption) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
        </div>

        <div class="flex gap-6">
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $gallery->is_featured)) class="rounded border-slate-300">
                <span>Featured on Homepage</span>
            </label>
            <label class="flex items-center gap-2 text-sm text-slate-700">
                <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $gallery->is_published)) class="rounded border-slate-300">
                <span>Published</span>
            </label>
        </div>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary">Save Photo</button>
            <a href="{{ route('admin.galleries.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
