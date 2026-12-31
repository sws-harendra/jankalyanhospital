@extends('layouts.admin')

@section('title', 'Gallery Management')
@section('header', 'Photo Gallery Management')

@section('content')
<div class="flex justify-between items-center">
    <p class="text-sm text-slate-600">Upload and organize hospital campus, rooms, departments, and medical facility photos.</p>
    <a href="{{ route('admin.galleries.create') }}" class="btn-primary">+ Upload Photo</a>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    @foreach($galleries as $item)
        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col">
            <div class="aspect-[4/3] bg-slate-100">
                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
            </div>
            <div class="p-4 flex-1 flex flex-col justify-between space-y-3">
                <div>
                    <span class="text-[11px] font-semibold uppercase text-brand-green">{{ $item->category }}</span>
                    <h3 class="font-bold text-sm text-brand-navy">{{ $item->title }}</h3>
                </div>
                <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-xs">
                    <a href="{{ route('admin.galleries.edit', $item) }}" class="font-semibold text-brand-navy hover:underline">Edit</a>
                    <form method="POST" action="{{ route('admin.galleries.destroy', $item) }}" onsubmit="return confirm('Delete this photo?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="font-semibold text-red-600 hover:underline cursor-pointer">Delete</button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
