@extends('layouts.admin')

@section('title', $charge->exists ? 'Edit OPD Charge' : 'Add OPD Charge')
@section('header', $charge->exists ? 'Edit OPD Charge' : 'Add OPD Charge Entry')

@section('content')
<div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 max-w-2xl">
    <form method="POST" action="{{ $charge->exists ? route('admin.opd-charges.update', $charge) : route('admin.opd-charges.store') }}" class="space-y-4">
        @csrf
        @if($charge->exists) @method('PUT') @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Link Doctor (Optional)</label>
                <select name="doctor_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm bg-white">
                    <option value="">-- Optional --</option>
                    @foreach($doctors as $doc)
                        <option value="{{ $doc->id }}" @selected((int) old('doctor_id', $charge->doctor_id) === $doc->id)>{{ $doc->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Link Speciality (Optional)</label>
                <select name="speciality_id" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm bg-white">
                    <option value="">-- Optional --</option>
                    @foreach($specialities as $spec)
                        <option value="{{ $spec->id }}" @selected((int) old('speciality_id', $charge->speciality_id) === $spec->id)>{{ $spec->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Doctor Display Name *</label>
                <input type="text" name="doctor_name" value="{{ old('doctor_name', $charge->doctor_name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Speciality Display Name *</label>
                <input type="text" name="speciality_name" value="{{ old('speciality_name', $charge->speciality_name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Consultation Type *</label>
                <input type="text" name="consultation_type" value="{{ old('consultation_type', $charge->consultation_type ?: 'General OPD') }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">OPD Charges *</label>
                <input type="text" name="opd_charges" value="{{ old('opd_charges', $charge->opd_charges) }}" required placeholder="e.g. ₹200 (Configurable)" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Available Days *</label>
                <input type="text" name="available_days" value="{{ old('available_days', $charge->available_days) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Consultation Timing *</label>
                <input type="text" name="consultation_timing" value="{{ old('consultation_timing', $charge->consultation_timing) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Notes</label>
                <input type="text" name="notes" value="{{ old('notes', $charge->notes) }}" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Sort Order *</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $charge->sort_order ?? 0) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $charge->is_published)) class="rounded border-slate-300">
            <span>Published</span>
        </label>

        <div class="flex gap-3 pt-2">
            <button type="submit" class="btn-primary">Save</button>
            <a href="{{ route('admin.opd-charges.index') }}" class="btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
