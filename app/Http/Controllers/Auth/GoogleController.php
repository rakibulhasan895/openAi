<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;


class GoogleController extends Controller
{

    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback(Request $request) {

        //check if request is success

        $error = $request->error;
        if ($error) {
            return redirect()->route('login')->with('error', $error);
        }

        $googleUser = Socialite::driver('google')->stateless()->user();

        $user = User::firstOrCreate(
            ['email' => $googleUser->getEmail()],
            [
                'name' => $googleUser->getName(),
                'password' => bcrypt(Str::random(16)), // Random password
            ]
        );

        // ✅ Handle referral if exists in session
        if (!$user->referrer_id && Session::has('ref')) {
            $ref = Session::get('ref');
            $referrer = User::where('referral_code', $ref)->first();
            if ($referrer) {
                $user->referrer_id = $referrer->id;
                $referrer->increment('referral_bonus', 5);
                $user->save();
            }
            Session::forget('ref');
        }

        Auth::login($user);
        return redirect()->intended('/dashboard');
    }
}
