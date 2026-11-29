<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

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

        // Redirect berdasarkan role nya, jadi bisa banyak web di 1 project ini tanpa beda domain, cukup beda route nya aja
        $user = Auth::user();
        $redirects = [
            'd3v3l0p3r_ad1ty4br14n_porto' => 'dashboard.porto',
            'd3v3l0p3r_ad1ty4br14n_tools' => 'dashboard.tools',
        ];
        return redirect()->route($redirects[$user->role] ?? 'client.portofolio');
        // =====================================================================================================================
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
