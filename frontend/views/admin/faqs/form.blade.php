@extends('layouts.admin')

@section('title', $faq->exists ? 'Edit FAQ' : 'Add FAQ')
@section('header', $faq->exists ? 'Edit FAQ' : 'Add FAQ')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 max-w-2xl">
    <form method="POST" action="{{ $faq->exists ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}" class="space-y-4">
        @csrf
        @if($faq->exists) @method('PUT') @endif

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Question *</label>
            <input type="text" name="question" value="{{ old('question', $faq->question) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Answer *</label>
            <textarea name="answer" rows="4" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">{{ old('answer', $faq->answer) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Category *</label>
                <input type="text" name="category" value="{{ old('category', $faq->category ?: 'General') }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Sort Order *</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $faq->sort_order ?? 0) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $faq->is_published)) class="rounded border-slate-300">
            <span>Published on Website</span>
        </label>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary">Save FAQ</button>
            <a href="{{ route('admin.faqs.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
