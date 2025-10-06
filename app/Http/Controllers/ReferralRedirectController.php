<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReferralRedirectController extends Controller {

    public function handle($encoded) {
        try {
            $referralCode = base64_decode($encoded);
            return redirect()->route('register', ['ref' => $referralCode]);
        } catch (\Exception $e) {
            return redirect()->route('register');
        }
    }
}
