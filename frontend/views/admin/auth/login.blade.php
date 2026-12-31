<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/jpeg" href="{{ $hospital->logo_url }}">
    <title>Admin Login - {{ $hospital->hospital_name }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['../frontend/css/app.css', '../frontend/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-brand-navy via-brand-navy-dark to-slate-900 flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-7 sm:p-9 space-y-6">
        <div class="text-center space-y-3">
            <img src="{{ $hospital->logo_url }}" alt="{{ $hospital->hospital_name }}" class="w-20 h-20 rounded-full mx-auto border-2 border-slate-200 shadow-xs">
            <div>
                <h1 class="text-xl font-extrabold text-brand-navy">Hospital Admin Login</h1>
                <p class="text-xs text-slate-500 mt-0.5">{{ $hospital->hospital_name }}</p>
            </div>
        </div>

        @if(session('status'))
            <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-medium">
                {{ session('status') }}
            </div>
        @endif

        @if($errors->any())
            <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs font-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Email Address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-navy/20 focus:border-brand-navy">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-600">Password</label>
                    <a href="{{ route('admin.password.request') }}" class="text-xs font-semibold text-brand-green hover:underline">Forgot Password?</a>
                </div>
                <input type="password" id="password" name="password" required
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-brand-navy/20 focus:border-brand-navy">
            </div>

            <label class="flex items-center gap-2 text-xs text-slate-600">
                <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-brand-navy">
                <span>Keep me signed in</span>
            </label>

            <button type="submit" class="btn-primary w-full">
                <i data-lucide="lock" class="w-4 h-4"></i>
                <span>Sign In to Dashboard</span>
            </button>
        </form>

        <div class="text-center pt-2 border-t border-slate-100">
            <a href="{{ route('home') }}" class="text-xs font-medium text-slate-500 hover:text-brand-navy">&larr; Back to Hospital Website</a>
        </div>
    </div>
</body>
</html>
