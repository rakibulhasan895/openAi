<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class InvestmentController extends Controller
{
    function index()
    {

        return view('investment.index');
    }

}
