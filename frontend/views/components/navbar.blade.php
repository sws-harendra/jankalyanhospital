<header x-data="{ mobileOpen: false }" class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-xs">
    <!-- Top Utility Bar -->
    <div class="bg-brand-navy text-white text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2 flex flex-wrap items-center justify-between gap-2">
            <div class="flex flex-wrap items-center gap-x-5 gap-y-1">
                <span class="inline-flex items-center gap-1.5 text-emerald-300 font-medium">
                    <i data-lucide="shield-plus" class="w-3.5 h-3.5"></i>
                    <span>{{ $hospital->trust_name ?: 'Run By Jan Kalyan Charitable Trust' }}</span>
                </span>
                @if($hospital->opd_timings_summary)
                    <span class="hidden md:inline-flex items-center gap-1.5 text-slate-200">
                        <i data-lucide="clock" class="w-3.5 h-3.5 text-emerald-300"></i>
                        <span>OPD: {{ $hospital->opd_timings_summary }}</span>
                    </span>
                @endif
            </div>
            <div class="flex items-center gap-4">
                <a href="tel:{{ preg_replace('/\s+/', '', $hospital->emergency_phone) }}"
                   class="inline-flex items-center gap-1.5 font-semibold text-white bg-red-600/90 hover:bg-red-600 px-2.5 py-0.5 rounded-full transition-colors">
                    <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                    <span>24x7 Emergency: {{ $hospital->emergency_phone }}</span>
                </a>
                @if($hospital->whatsapp_url)
                    <a href="{{ $hospital->whatsapp_url }}" target="_blank" rel="noopener noreferrer"
                       class="hidden sm:inline-flex items-center gap-1 text-emerald-300 hover:text-white transition-colors">
                        <i data-lucide="message-circle" class="w-3.5 h-3.5"></i>
                        <span>WhatsApp</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Main Navigation -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20 gap-4">
            <!-- Brand -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 min-w-0 group">
                <img src="{{ $hospital->logo_url }}"
                     alt="{{ $hospital->hospital_name }} Logo"
                     class="w-13 h-13 sm:w-14 sm:h-14 rounded-full object-cover border-2 border-brand-navy/15 shadow-xs shrink-0 group-hover:scale-105 transition-transform">
                <div class="min-w-0">
                    <div class="font-bold text-sm sm:text-base lg:text-[17px] text-brand-navy leading-tight truncate">
                        {{ $hospital->hospital_name }}
                    </div>
                    <div class="text-[11px] sm:text-xs font-medium text-brand-green truncate">
                        {{ $hospital->trust_name ?: 'Run By Jan Kalyan Charitable Trust' }}
                    </div>
                </div>
            </a>

            <!-- Desktop Menu -->
            <nav class="hidden xl:flex items-center gap-1" aria-label="Main Navigation">
                @php
                    $navLinks = [
                        ['label' => 'Home', 'route' => 'home', 'active' => request()->routeIs('home')],
                        ['label' => 'About Us', 'route' => 'about', 'active' => request()->routeIs('about')],
                        ['label' => 'Doctors', 'route' => 'doctors.index', 'active' => request()->routeIs('doctors.*')],
                        ['label' => 'Specialities', 'route' => 'specialities.index', 'active' => request()->routeIs('specialities.*')],
                        ['label' => 'Services', 'route' => 'services.index', 'active' => request()->routeIs('services.*')],
                        ['label' => 'Facilities', 'route' => 'facilities', 'active' => request()->routeIs('facilities')],
                        ['label' => 'Gallery', 'route' => 'gallery', 'active' => request()->routeIs('gallery')],
                        ['label' => 'Contact Us', 'route' => 'contact', 'active' => request()->routeIs('contact')],
                    ];
                @endphp

                @foreach($navLinks as $link)
                    <a href="{{ route($link['route']) }}"
                       class="px-3 py-2 rounded-lg text-sm font-medium transition-colors whitespace-nowrap {{ $link['active'] ? 'text-brand-navy bg-slate-100 font-semibold' : 'text-slate-600 hover:text-brand-navy hover:bg-slate-50' }}">
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>

            <!-- Action CTA + Mobile Trigger -->
            <div class="flex items-center gap-2.5 shrink-0">
                <a href="{{ route('appointment.create') }}" class="hidden sm:inline-flex btn-primary !py-2.5 !px-4 text-xs sm:text-sm whitespace-nowrap">
                    <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                    <span>Appointment Enquiry</span>
                </a>

                <button type="button"
                        @click="mobileOpen = !mobileOpen"
                        :aria-expanded="mobileOpen.toString()"
                        aria-label="Toggle navigation menu"
                        class="xl:hidden inline-flex items-center justify-center p-2.5 rounded-xl border border-slate-200 text-brand-navy hover:bg-slate-50 cursor-pointer">
                    <i data-lucide="menu" x-show="!mobileOpen" class="w-5 h-5"></i>
                    <i data-lucide="x" x-show="mobileOpen" x-cloak class="w-5 h-5"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile / Tablet Drawer -->
    <div x-show="mobileOpen"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="xl:hidden border-t border-slate-200 bg-white">
        <div class="max-w-7xl mx-auto px-4 py-4 space-y-1.5">
            @foreach($navLinks as $link)
                <a href="{{ route($link['route']) }}"
                   @click="mobileOpen = false"
                   class="block px-4 py-2.5 rounded-xl text-sm font-medium {{ $link['active'] ? 'bg-brand-navy text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                    {{ $link['label'] }}
                </a>
            @endforeach
            <a href="{{ route('opd-charges') }}"
               @click="mobileOpen = false"
               class="block px-4 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('opd-charges') ? 'bg-brand-navy text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                OPD Charges
            </a>
            <div class="pt-3 grid grid-cols-1 sm:grid-cols-2 gap-2.5 border-t border-slate-100">
                <a href="tel:{{ preg_replace('/\s+/', '', $hospital->emergency_phone) }}" class="btn-emergency w-full">
                    <i data-lucide="phone-call" class="w-4 h-4"></i>
                    <span>Emergency: {{ $hospital->emergency_phone }}</span>
                </a>
                <a href="{{ route('appointment.create') }}" class="btn-primary w-full">
                    <i data-lucide="calendar-plus" class="w-4 h-4"></i>
                    <span>Appointment Enquiry</span>
                </a>
            </div>
        </div>
    </div>
</header>
