<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Jenssegers\Agent\Agent;
use App\Models\UserDevice;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        // 2. Jika berhasil, SEKARANG kita punya user yang login. Cek status 'is_active'.
        $user = Auth::user();

        if ($user->email_verified_at && !$user->is_active) {
            // Jika tidak aktif, paksa logout kembali agar tidak ada sesi tersisa,
            // lalu kirim pesan error.
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        // 3. Jika user aktif, lanjutkan proses seperti biasa
        $request->session()->regenerate();
        $user = Auth::user();
        $agent = new Agent();

        UserDevice::updateOrCreate(
            [
                'user_id' => $user->id,
                'user_agent' => $request->userAgent(),
            ],
            [
                'device_name' => $agent->device() ?: 'Desktop',
                'browser' => $agent->browser(),
                'platform' => $agent->platform(),
                'ip_address' => $request->ip(),
                'session_id' => $request->session()->getId(),
                'last_login_at' => now(),
            ]
        );
        return redirect()->intended(route('dashboard', absolute: false));
    }
    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        UserDevice::where('session_id', $request->session()->getId())
            ->update([
                'last_logout_at' => now()
            ]);
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
