<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Forgot Password - {{ $hospital->hospital_name }}</title>
    @vite(['../frontend/css/app.css', '../frontend/js/app.js'])
</head>
<body class="min-h-screen bg-slate-900 flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-8 space-y-5">
        <div class="text-center space-y-2">
            <img src="{{ $hospital->logo_url }}" alt="Logo" class="w-16 h-16 rounded-full mx-auto">
            <h1 class="text-xl font-extrabold text-brand-navy">Reset Admin Password</h1>
            <p class="text-xs text-slate-500">Enter your registered administrator email address.</p>
        </div>

        @if(session('status'))
            <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs">{{ session('status') }}</div>
        @endif

        @if($errors->any())
            <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.password.email') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-xs font-semibold uppercase text-slate-600 mb-1.5">Admin Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <button type="submit" class="btn-primary w-full">Request Password Reset</button>
        </form>

        <div class="text-center">
            <a href="{{ route('admin.login') }}" class="text-xs font-semibold text-brand-navy hover:underline">&larr; Back to Login</a>
        </div>
    </div>
</body>
</html>
