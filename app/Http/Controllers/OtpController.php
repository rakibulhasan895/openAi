<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Spatie\OneTimePasswords\Enums\ConsumeOneTimePasswordResult;

class OtpController extends Controller
{
    public function showVerifyForm(Request $request)
    {
        return view('auth.verify-otp', ['email' => $request->email]);
    }



public function verifyOtp(Request $request)
{
    // Validate request data
    $data = $request->validate([
        'email' => 'required|email',
        'one_time_password' => 'required|string',
    ]);

    // Find the password reset record
    $resetRecord = DB::table('password_resets')
        ->where('email', $data['email'])
        ->first();

    if (!$resetRecord) {
        return back()->withErrors(['email' => 'No password reset request found for this email.']);
    }

    // Check if token matches
    // if (!Hash::check($data['one_time_password'], $resetRecord->token)) {
    //     return back()->withErrors(['one_time_password' => 'Invalid OTP.']);
    // }
    // Check if token matches (plain text comparison)
if ($data['one_time_password'] !== $resetRecord->token) {
    return back()->withErrors(['one_time_password' => 'Invalid OTP.']);
}


    // Optional: Check if expired (Laravel default is usually 60 min)
    if (now()->diffInMinutes($resetRecord->created_at) > 15) {
        return back()->withErrors(['one_time_password' => 'OTP has expired.']);
    }

    // OTP valid → log the user in
    $user = User::where('email', $data['email'])->firstOrFail();

    if (is_null($user->email_verified_at)) {
        $user->email_verified_at = now();
        $user->save();
    }

    Auth::login($user);
    $request->session()->regenerate();

    // Delete the used token
    DB::table('password_resets')->where('email', $data['email'])->delete();

    return redirect()->intended('/')
        ->with('status', 'OTP verified successfully!');
}

}

