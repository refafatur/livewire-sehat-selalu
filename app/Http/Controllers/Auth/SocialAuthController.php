<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Str;

class SocialAuthController extends Controller
{
    public function redirectToProvider()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleProviderCallback()
    {
        $googleUser = Socialite::driver('google')->stateless()->user();

        // Only allow Gmail addresses if you want to restrict to @gmail.com
        // You can change this logic to allow domain-specific accounts.
        if (!Str::endsWith(strtolower($googleUser->getEmail()), '@gmail.com')) {
            return redirect('/')->with('error', 'Login hanya untuk akun Gmail.');
        }

        // Find or create user
        $user = User::firstOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'name' => $googleUser->getName() ?? $googleUser->getNickname(),
                'password' => bcrypt(Str::random(40)), // random password: OAuth users don't use it
            ]
        );

        auth()->login($user);

        return redirect()->intended('/petugas-loket');
    }
}
