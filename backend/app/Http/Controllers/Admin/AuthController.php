<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('admin.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors(['email' => 'Invalid email address or password.']);
        }

        $user = Auth::user();
        if (! $user || ! $user->isAdmin()) {
            Auth::logout();
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'This account does not have active administrator access.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('status', 'You have been securely logged out.');
    }

    public function showForgotPassword(): View
    {
        return view('admin.auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate(['email' => ['required', 'email']]);

        $user = User::query()->where('email', $request->string('email')->toString())->first();

        if (! $user || ! $user->isAdmin()) {
            return back()->with('status', 'If that email belongs to an admin account, a password reset link has been generated.');
        }

        $plainToken = Str::random(64);
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $user->email],
            ['token' => Hash::make($plainToken), 'created_at' => now()]
        );

        $resetUrl = route('admin.password.reset', [
            'token' => $plainToken,
            'email' => $user->email,
        ]);

        if (config('mail.default') === 'log') {
            logger()->info('Admin password reset requested', ['email' => $user->email, 'reset_url' => $resetUrl]);
        }

        return back()->with('status', 'Password reset instructions have been prepared. In local mail-log environments, check storage/logs/laravel.log or contact the system administrator.');
    }

    public function showResetForm(Request $request, string $token): View
    {
        return view('admin.auth.reset-password', [
            'token' => $token,
            'email' => $request->string('email')->toString(),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->string('email')->toString())
            ->first();

        if (! $record || ! Hash::check($request->string('token')->toString(), $record->token)) {
            return back()->withErrors(['email' => 'Invalid or expired password reset token.']);
        }

        if (now()->diffInMinutes($record->created_at) > 60) {
            return back()->withErrors(['email' => 'This password reset link has expired.']);
        }

        $user = User::query()->where('email', $request->string('email')->toString())->firstOrFail();
        $user->update(['password' => $request->string('password')->toString()]);

        DB::table('password_reset_tokens')->where('email', $user->email)->delete();

        return redirect()->route('admin.login')
            ->with('status', 'Your password has been updated. You can now sign in.');
    }
}
