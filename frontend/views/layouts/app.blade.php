<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/jpeg" href="{{ $hospital->logo_url }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @include('components.seo-head', [
        'seo' => $seo ?? null,
        'title' => $metaTitle ?? null,
        'description' => $metaDescription ?? null,
        'ogImage' => $ogImage ?? null,
        'ogType' => $ogType ?? 'website',
        'extraSchema' => $extraSchema ?? null,
        'breadcrumbs' => $breadcrumbs ?? [],
    ])

    @vite(['../frontend/css/app.css', '../frontend/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-white text-slate-800">
    @include('components.navbar')

    <main class="flex-1">
        @yield('content')
    </main>

    @include('components.footer')

    <!-- Floating Quick Emergency / WhatsApp Bar on Mobile -->
    <div class="fixed bottom-4 right-4 z-30 flex flex-col gap-2.5 sm:hidden">
        @if($hospital->whatsapp_url)
            <a href="{{ $hospital->whatsapp_url }}" target="_blank" rel="noopener noreferrer"
               aria-label="Chat on WhatsApp"
               class="w-12 h-12 rounded-full bg-brand-green text-white shadow-lg shadow-emerald-900/25 flex items-center justify-center">
                <i data-lucide="message-circle" class="w-5 h-5"></i>
            </a>
        @endif
        <a href="tel:{{ preg_replace('/\s+/', '', $hospital->emergency_phone) }}"
           aria-label="Call Emergency"
           class="w-12 h-12 rounded-full bg-brand-red text-white shadow-lg shadow-red-900/25 flex items-center justify-center">
            <i data-lucide="phone-call" class="w-5 h-5"></i>
        </a>
    </div>

    @stack('scripts')
</body>
</html>
