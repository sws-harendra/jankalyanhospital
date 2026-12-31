@props(['doctor'])

@php
    $primarySpec = $doctor->primary_speciality;
@endphp

<article class="hospital-card overflow-hidden flex flex-col">
    <div class="relative aspect-[4/3] bg-slate-100 overflow-hidden">
        @if($doctor->photo_url)
            <img src="{{ $doctor->photo_url }}"
                 alt="{{ $doctor->name }} - {{ $primarySpec?->name ?? 'Specialist Doctor' }}"
                 loading="lazy"
                 class="w-full h-full object-cover object-top transition-transform duration-500 hover:scale-105">
        @else
            <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-slate-100 to-emerald-50 text-brand-navy/40">
                <i data-lucide="user-round" class="w-16 h-16"></i>
            </div>
        @endif

        @if($primarySpec)
            <span class="absolute top-3 left-3 inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-white/95 text-brand-navy shadow-xs backdrop-blur-xs">
                <i data-lucide="{{ $primarySpec->icon_name ?: 'stethoscope' }}" class="w-3.5 h-3.5 text-brand-green"></i>
                <span>{{ $primarySpec->name }}</span>
            </span>
        @endif
    </div>

    <div class="p-5 sm:p-6 flex-1 flex flex-col">
        <div class="space-y-1">
            <h3 class="text-lg font-bold text-brand-navy leading-snug">
                <a href="{{ route('doctors.show', $doctor->slug) }}" class="hover:text-brand-green transition-colors">
                    {{ $doctor->name }}
                </a>
            </h3>
            <p class="text-xs font-semibold text-brand-green">{{ $doctor->qualification }}</p>
            @if($doctor->designation)
                <p class="text-xs text-slate-500">{{ $doctor->designation }}</p>
            @endif
        </div>

        <dl class="mt-4 pt-4 border-t border-slate-100 space-y-2 text-xs text-slate-600 flex-1">
            <div class="flex items-center justify-between gap-2">
                <dt class="inline-flex items-center gap-1.5 text-slate-500">
                    <i data-lucide="award" class="w-3.5 h-3.5 text-brand-navy"></i>
                    <span>Experience</span>
                </dt>
                <dd class="font-semibold text-slate-800">{{ $doctor->experience_label ?: ($doctor->experience_years . '+ Years') }}</dd>
            </div>
            @if($doctor->available_days)
                <div class="flex items-center justify-between gap-2">
                    <dt class="inline-flex items-center gap-1.5 text-slate-500">
                        <i data-lucide="calendar-days" class="w-3.5 h-3.5 text-brand-navy"></i>
                        <span>Available Days</span>
                    </dt>
                    <dd class="font-medium text-slate-800 text-right">{{ $doctor->available_days }}</dd>
                </div>
            @endif
            @if($doctor->opd_timing)
                <div class="flex items-center justify-between gap-2">
                    <dt class="inline-flex items-center gap-1.5 text-slate-500">
                        <i data-lucide="clock" class="w-3.5 h-3.5 text-brand-navy"></i>
                        <span>OPD Timing</span>
                    </dt>
                    <dd class="font-medium text-slate-800 text-right">{{ $doctor->opd_timing }}</dd>
                </div>
            @endif
            @if($doctor->opd_fee)
                <div class="flex items-center justify-between gap-2">
                    <dt class="inline-flex items-center gap-1.5 text-slate-500">
                        <i data-lucide="indian-rupee" class="w-3.5 h-3.5 text-brand-green"></i>
                        <span>OPD Fee</span>
                    </dt>
                    <dd class="font-bold text-brand-green">{{ $doctor->opd_fee }}</dd>
                </div>
            @endif
        </dl>

        <div class="mt-5 grid grid-cols-2 gap-2.5">
            <a href="{{ route('doctors.show', $doctor->slug) }}" class="btn-secondary !py-2.5 !px-3 text-xs">
                <span>View Profile</span>
            </a>
            <a href="{{ route('appointment.create', ['doctor' => $doctor->id, 'speciality' => $primarySpec?->id]) }}" class="btn-primary !py-2.5 !px-3 text-xs">
                <span>Enquiry</span>
            </a>
        </div>
    </div>
</article>
