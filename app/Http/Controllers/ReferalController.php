<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ReferalController extends Controller
{
    function index()
    {

        $referrals = User::whereNotNull('users.referrer_id')
            ->with('referrer')
            ->get();

        return view('referral.index', compact('referrals'));
    }

    function myReferrals()
    {

        $user = auth()->user();

        $referrals = User::whereNotNull('users.referrer_id')
            ->where('users.referrer_id', $user->id)
            ->with('referrer')
            ->get();

        return view('account.referrals', compact('referrals'));
    }

}
