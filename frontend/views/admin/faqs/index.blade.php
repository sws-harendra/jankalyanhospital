@extends('layouts.admin')

@section('title', 'FAQ Management')
@section('header', 'Frequently Asked Questions')

@section('content')
<div class="flex justify-between items-center">
    <p class="text-sm text-slate-600">Manage questions and answers displayed in the homepage FAQ accordion.</p>
    <a href="{{ route('admin.faqs.create') }}" class="btn-primary">+ Add FAQ</a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
    <table class="min-w-full divide-y divide-slate-200 text-sm">
        <thead class="bg-slate-50 text-xs text-slate-500 uppercase">
            <tr>
                <th class="px-5 py-3 text-left">Question</th>
                <th class="px-5 py-3 text-left">Category</th>
                <th class="px-5 py-3 text-left">Status</th>
                <th class="px-5 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($faqs as $faq)
                <tr>
                    <td class="px-5 py-3.5 font-semibold text-brand-navy">{{ $faq->question }}</td>
                    <td class="px-5 py-3.5 text-slate-600">{{ $faq->category }}</td>
                    <td class="px-5 py-3.5 text-xs">{{ $faq->is_published ? 'Published' : 'Hidden' }}</td>
                    <td class="px-5 py-3.5 text-right space-x-2">
                        <a href="{{ route('admin.faqs.edit', $faq) }}" class="text-xs font-semibold text-brand-navy hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" class="inline" onsubmit="return confirm('Delete this FAQ?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-red-600 hover:underline cursor-pointer">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
