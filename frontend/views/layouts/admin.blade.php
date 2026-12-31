<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/jpeg" href="{{ $hospital->logo_url }}">
    <title>@yield('title', 'Admin Panel') - {{ $hospital->hospital_name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['../frontend/css/app.css', '../frontend/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen" x-data="{ sidebarOpen: false }">
    <div class="flex min-h-screen">
        <!-- Mobile Backdrop -->
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
             class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden"></div>

        <!-- Sidebar -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               class="fixed inset-y-0 left-0 z-50 w-72 bg-brand-navy text-slate-200 flex flex-col transition-transform duration-200 lg:static lg:translate-x-0 shrink-0">
            <div class="p-5 border-b border-white/10 flex items-center justify-between gap-3">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0">
                    <img src="{{ $hospital->logo_url }}" alt="Logo" class="w-10 h-10 rounded-full bg-white p-0.5 shrink-0">
                    <div class="min-w-0">
                        <div class="text-sm font-bold text-white truncate">Admin Console</div>
                        <div class="text-[11px] text-emerald-300 truncate">{{ $hospital->hospital_name }}</div>
                    </div>
                </a>
                <button type="button" @click="sidebarOpen = false" class="lg:hidden text-slate-300 hover:text-white cursor-pointer">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto p-4 space-y-1 text-sm" aria-label="Admin Sidebar">
                @php
                    $menuGroups = [
                        'Overview' => [
                            ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'icon' => 'layout-dashboard'],
                            ['label' => 'Appointment Enquiries', 'route' => 'admin.appointment-enquiries.index', 'active' => 'admin.appointment-enquiries.*', 'icon' => 'calendar-check'],
                            ['label' => 'Contact Enquiries', 'route' => 'admin.contact-enquiries.index', 'active' => 'admin.contact-enquiries.*', 'icon' => 'inbox'],
                        ],
                        'Clinical & Doctors' => [
                            ['label' => 'Doctors Management', 'route' => 'admin.doctors.index', 'active' => 'admin.doctors.*', 'icon' => 'user-round-check'],
                            ['label' => 'Specialities', 'route' => 'admin.specialities.index', 'active' => 'admin.specialities.*', 'icon' => 'stethoscope'],
                            ['label' => 'Services', 'route' => 'admin.services.index', 'active' => 'admin.services.*', 'icon' => 'heart-pulse'],
                            ['label' => 'OPD Charges', 'route' => 'admin.opd-charges.index', 'active' => 'admin.opd-charges.*', 'icon' => 'indian-rupee'],
                            ['label' => 'OPD Timings', 'route' => 'admin.doctor-schedules.index', 'active' => 'admin.doctor-schedules.*', 'icon' => 'clock'],
                        ],
                        'Website Content' => [
                            ['label' => 'Hospital Profile', 'route' => 'admin.settings.edit', 'params' => ['tab' => 'profile'], 'active' => 'admin.settings.edit', 'icon' => 'building-2', 'tab' => 'profile'],
                            ['label' => 'About Us Content', 'route' => 'admin.settings.edit', 'params' => ['tab' => 'about'], 'active' => 'admin.settings.edit', 'icon' => 'file-text', 'tab' => 'about'],
                            ['label' => 'Homepage Sections', 'route' => 'admin.homepage-sections.index', 'active' => 'admin.homepage-sections.*', 'icon' => 'panels-top-left'],
                            ['label' => 'Hospital Statistics', 'route' => 'admin.statistics.index', 'active' => 'admin.statistics.*', 'icon' => 'bar-chart-3'],
                            ['label' => 'Facilities', 'route' => 'admin.facilities.index', 'active' => 'admin.facilities.*', 'icon' => 'hospital'],
                            ['label' => 'Photo Gallery', 'route' => 'admin.galleries.index', 'active' => 'admin.galleries.*', 'icon' => 'images'],
                            ['label' => 'Testimonials', 'route' => 'admin.testimonials.index', 'active' => 'admin.testimonials.*', 'icon' => 'message-square-quote'],
                            ['label' => 'FAQs', 'route' => 'admin.faqs.index', 'active' => 'admin.faqs.*', 'icon' => 'help-circle'],
                        ],
                        'System & SEO' => [
                            ['label' => 'SEO Management', 'route' => 'admin.seo-settings.index', 'active' => 'admin.seo-settings.*', 'icon' => 'globe'],
                            ['label' => 'Website Settings', 'route' => 'admin.settings.edit', 'params' => ['tab' => 'website'], 'active' => 'admin.settings.edit', 'icon' => 'settings', 'tab' => 'website'],
                            ['label' => 'Admin Profile & Password', 'route' => 'admin.profile.edit', 'active' => 'admin.profile.*', 'icon' => 'shield-check'],
                        ],
                    ];
                @endphp

                @foreach($menuGroups as $group => $items)
                    <div class="pt-3 pb-1 px-3 text-[11px] font-bold uppercase tracking-wider text-slate-400">
                        {{ $group }}
                    </div>
                    @foreach($items as $item)
                        @php
                            $isActive = request()->routeIs($item['active']);
                            if (isset($item['tab'])) {
                                $isActive = $isActive && request('tab', 'profile') === $item['tab'];
                            }
                        @endphp
                        <a href="{{ route($item['route'], $item['params'] ?? []) }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl font-medium transition-colors {{ $isActive ? 'bg-brand-green text-white shadow-xs' : 'text-slate-300 hover:bg-white/10 hover:text-white' }}">
                            <i data-lucide="{{ $item['icon'] }}" class="w-4 h-4 shrink-0"></i>
                            <span class="truncate">{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                @endforeach
            </nav>

            <div class="p-4 border-t border-white/10 space-y-2">
                <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer"
                   class="flex items-center justify-center gap-2 w-full px-3 py-2 rounded-xl bg-white/10 hover:bg-white/15 text-xs font-semibold text-white transition-colors">
                    <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                    <span>View Live Website</span>
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"
                            class="flex items-center justify-center gap-2 w-full px-3 py-2 rounded-xl bg-red-600/80 hover:bg-red-600 text-xs font-semibold text-white transition-colors cursor-pointer">
                        <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Area -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="bg-white border-b border-slate-200 px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4 sticky top-0 z-30">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" @click="sidebarOpen = true"
                            class="lg:hidden p-2 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-50 cursor-pointer">
                        <i data-lucide="menu" class="w-5 h-5"></i>
                    </button>
                    <h1 class="text-base sm:text-lg font-bold text-brand-navy truncate">@yield('header', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-2 text-xs sm:text-sm font-medium text-slate-700 hover:text-brand-navy">
                        <span class="w-8 h-8 rounded-full bg-brand-navy text-white flex items-center justify-center font-bold text-xs">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </span>
                        <span class="hidden sm:inline">{{ auth()->user()->name }}</span>
                    </a>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8 space-y-6">
                @if(session('success'))
                    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm flex items-center gap-2.5">
                        <i data-lucide="check-circle-2" class="w-5 h-5 text-brand-green shrink-0"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-900 text-sm space-y-1">
                        <p class="font-bold">Please fix the following errors:</p>
                        <ul class="list-disc pl-5 text-xs space-y-0.5">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
