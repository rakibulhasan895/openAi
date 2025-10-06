<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Stripe\Stripe;

class PackageController extends Controller
{
    function index()
    {
        $packages = Package::all();
        return view('admin.packages.index', compact('packages'));
    }

    function create()
    {
        return view('admin.packages.create');
    }

    function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required',
            'duration' => 'required'
        ]);

        $data = $request->only([
            'name',
            'description',
            'price',
            'duration'
        ]);

        $package = Package::create($data);

        return redirect()->route('packages.index');

    }

    function edit($id)
    {
        $package = Package::find($id);
        return view('admin.packages.edit', compact('package'));
    }

    function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required',
            'duration' => 'required'
        ]);

        $data = $request->only([
            'name',
            'description',
            'price',
            'duration'
        ]);

        $package = Package::find($id);
        $package->update($data);

        return redirect()->route('packages.index');
    }


    function purchase()
    {

        $stripeSecretKey = config('services.stripe.secret');

        Stripe::setApiKey($stripeSecretKey);

        $package = Package::first();

        $user = auth()->user();

        //check if user already has a subscription

        $subscription = Subscription::where('user_id', $user->id)->first();
        $upgradeMode = \request()->get('upgrade', false);

        if ($subscription && !$upgradeMode) {

            return redirect()->back()->with('error', 'You already have a subscription.');
        }

        //dd(route('package-purchase-success'));

        $session = \Stripe\Checkout\Session::create([
            'line_items' => [
                [
                    'price_data' => [
                        'product_data' => [
                            'name' => $package->name,
                        ],
                        'unit_amount' => round($package->price * 100, 2),
                        'currency' => 'usd',
                    ],
                    'quantity' => 1,
                ],
            ],
            'mode' => 'payment',
            'success_url' => route('package-purchase-success') . '?session_id={CHECKOUT_SESSION_ID}',
            // 'cancel_url' => '/payment-cancel',
            'metadata' => [
                'user_id' => $user->id,
                'payable_amount' => $package->price,
                'package_id' => $package->id,
                'success_url' => route('packages.index'),
                'cancel_url' => route('packages.index'),
                'upgrade_mode' => $upgradeMode
            ]
        ]);

        // dd($session);

        return redirect($session->url);

    }

    function success(Request $request)
    {
        $stripeSecretKey = config('services.stripe.secret');

        Stripe::setApiKey($stripeSecretKey);

        $session = \Stripe\Checkout\Session::retrieve($request->get('session_id'));

        if ($session->payment_status == 'paid') {
            $package = Package::find($session->metadata->package_id);
            $userId = $session->metadata->user_id;
            $payableAmount = $session->metadata->payable_amount;

            $startDate = now();

            if ($package->duration == 'monthly') {
                $endDate = now()->addMonths(1);
            } else {
                $endDate = now()->addYears(1);
            }
            $subscription = new Subscription();
            $subscription->user_id = $userId;
            $subscription->package_id = $package->id;
            $subscription->start_date = $startDate;
            $subscription->end_date = $endDate;
            $subscription->amount = $payableAmount;
            $subscription->save();

            $upgradeMode = $session->metadata->upgrade_mode;

            if ($upgradeMode) {
                //find user current subscription
                $subscription = Subscription::where('user_id', $userId)
                    ->where('end_date', '>', now())
                    ->first();
                $subscription->status = 'inactive';
                $subscription->save();
            }

            $successUrl = $session->metadata->success_url;

            return redirect()->route($successUrl)
                ->with('success', 'You have successfully subscribed to the package.');

        }

    }

    function mySubscription(){
        $user = auth()->user();
        $subscription = Subscription::with(['package'])->where('user_id', $user->id)
            ->where('end_date', '>', now())
            ->first();

        return view('account.subscription', compact('subscription'));

    }

    function cancelSubscription()
    {
        $user = auth()->user();
        $subscription = Subscription::where('user_id', $user->id)
            ->where('end_date', '>', now())
            ->first();
        
        $subscription->status = 'cancelled';
        $subscription->save();

        return redirect()->back()->with('success', 'You have successfully cancelled your subscription.');

    }
    function pricing()
    {

        $user = auth()->user();
        $activeSubscription = Subscription::where('user_id', $user->id)
            ->where('end_date', '>', now())
            ->first();

        $packages = Package::all();
        return view('account.pricing', compact('packages', 'activeSubscription'));
    }

}
