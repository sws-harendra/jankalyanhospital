<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Set New Password - {{ $hospital->hospital_name }}</title>
    @vite(['../frontend/css/app.css', '../frontend/js/app.js'])
</head>
<body class="min-h-screen bg-slate-900 flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl p-8 space-y-5">
        <h1 class="text-xl font-extrabold text-brand-navy text-center">Set New Password</h1>

        @if($errors->any())
            <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-xs">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.password.update') }}" class="space-y-4">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $email) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">New Password</label>
                <input type="password" name="password" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-600 mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm">
            </div>
            <button type="submit" class="btn-primary w-full">Update Password</button>
        </form>
    </div>
</body>
</html>
