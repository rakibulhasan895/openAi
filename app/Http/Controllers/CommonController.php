<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use Illuminate\Http\Request;

class CommonController extends Controller
{
    function payments()
    {
        $payments = Subscription::with('user')->latest()->get();
        return view('admin.payments', compact('payments'));
    }
}
