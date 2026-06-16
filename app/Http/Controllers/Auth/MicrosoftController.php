<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class MicrosoftController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('microsoft')->stateless()->redirect();
    }

    public function callback(): RedirectResponse
    {
        $microsoftUser = Socialite::driver('microsoft')->stateless()->user();

        $sub = $microsoftUser->getId();
        $email = $microsoftUser->getEmail();
        $name = $microsoftUser->getName() ?? ($microsoftUser->user['displayName'] ?? $email);

        $user = User::where('oidc_sub', $sub)->first();

        if (! $user && $email) {
            $user = User::where('email', $email)->first();
        }

        if (! $user) {
            $user = User::create([
                'name' => $name,
                'email' => $email ?? (Str::uuid().'@example.local'),
                'password' => Hash::make(Str::random(40)),
                'oidc_sub' => $sub,
                'role' => 'user',
            ]);
        } else {
            $user->forceFill([
                'name' => $name ?? $user->name,
                'email' => $email ?? $user->email,
                'oidc_sub' => $user->oidc_sub ?: $sub,
            ])->save();
        }

        Auth::login($user, remember: true);

        return redirect()->route('dashboard');
    }
}
