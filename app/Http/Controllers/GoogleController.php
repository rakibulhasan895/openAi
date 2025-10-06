<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller {

    public function redirect() {
        return Socialite::driver('google')->redirect();
    }

    public function callback() {
        $googleUser = Socialite::driver('google')->user();

        $user = User::firstOrCreate(
                        ['email' => $googleUser->email],
                        [
                            'name' => $googleUser->name,
                            'email_verified_at' => now(),
                            'password' => bcrypt(str()->random(24)),
                        ]
        );

        Auth::login($user);

        return redirect()->intended('/dashboard');
    }
}
