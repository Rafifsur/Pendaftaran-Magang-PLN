<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use App\Models\User; // Pastikan model User diimpor
use Illuminate\Support\Facades\Log; // Tambahkan ini untuk logging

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

        $request->session()->regenerate();

        // Dapatkan pengguna yang baru saja login
        $user = Auth::user();

        // Logging: Lihat peran pengguna yang terdeteksi
        Log::info('Pengguna login: ' . $user->email . ' dengan peran: ' . $user->role);

        // Periksa peran pengguna dan arahkan sesuai
        if ($user->role === 'admin' || $user->role === 'superadmin') {
            // Logging: Jika peran adalah 'admin' atau 'superadmin'
            Log::info('Mengarahkan ' . $user->email . ' ke dashboard admin.');
            return redirect()->intended(route('admin.dashboard'));
        }

        // Jika peran adalah 'user' (atau peran lain yang tidak admin/superadmin),
        // arahkan ke dashboard pengguna biasa
        Log::info('Mengarahkan ' . $user->email . ' ke dashboard pengguna biasa.');
        return redirect()->intended(route('dashboard'));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}

