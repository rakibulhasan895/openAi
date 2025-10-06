<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use App\Mail\OtpMail;
use App\Mail\SendOtpMail;
use Illuminate\Support\Facades\Mail;
use DB;

class RegisteredUserController extends Controller {

    /**
     * Display the registration view.
     */
    public function create(): View {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
	public function store(Request $request): RedirectResponse
	{
		$request->validate([
			'name' => ['required'],
			'email' => ['required', 'email'],
			'phone' => ['nullable'],
			'password' => ['required'],
			'password_confirmation' => ['required'],
		]);

		if ($request->password !== $request->password_confirmation) {
			return redirect()
				->back()
				->withErrors(['password_confirmation' => 'Password confirmation does not match.'])
				->withInput();
		}

		if (User::where('email', $request->email)->exists()) {
			return redirect()
				->back()
				->withErrors(['email' => 'This email is already registered. Please log in instead.'])
				->withInput();
		}

		$otp = rand(100000, 999999);

		DB::table('password_resets')->updateOrInsert(
			['email' => $request->email],
			['token' => $otp, 'created_at' => Carbon::now()]
		);

		Mail::to($request->email)->send(new SendOtpMail($otp));

		$userData = [
			'name' => $request->name,
			'email' => $request->email,
			'phone' => $request->phone,
			'password' => Hash::make($request->password),
		];

		if ($request->filled('ref')) {
			$referrer = User::where('referral_code', $request->ref)->first();
			if ($referrer) {
				$userData['referrer_id'] = $referrer->id;
				$userData['referral_bonus'] = 5;
			}
		}

		$user = User::create($userData);

		return redirect()->route('otp.verify.form', ['email' => $user->email]);
	}


}
