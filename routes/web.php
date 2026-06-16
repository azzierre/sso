<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\MicrosoftController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', [LoginController::class, 'show'])->name('login');
    Route::get('/login', [LoginController::class, 'show']);
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/auth/redirect/microsoft', [MicrosoftController::class, 'redirect'])->name('login.microsoft');
});

Route::get('/auth/callback/microsoft', [MicrosoftController::class, 'callback']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', function () {
        return view('page.profile');
    })->name('profile');

    Route::post('/logout', function () {
        $user = Auth::user();
        $hasMicrosoftAccount = $user && $user->oidc_sub;
        
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        
        // Jika login dengan Microsoft, logout dari Microsoft juga
        if ($hasMicrosoftAccount) {
            $tenant = config('services.microsoft.tenant', 'common');
            $postLogoutRedirectUri = urlencode(url('/'));
            $logoutUrl = "https://login.microsoftonline.com/{$tenant}/oauth2/v2.0/logout?post_logout_redirect_uri={$postLogoutRedirectUri}";
            return redirect($logoutUrl);
        }
        
        return redirect('/');
    })->name('logout');
});
