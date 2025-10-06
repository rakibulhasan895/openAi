<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserController extends Controller {

    public function index() {
        if (!auth()->user()->is_admin) {
            return redirect()->route('dashboard')->with('error', 'Not permitted.');
        }
        $users = User::orderBy('id', 'desc')->get();
        return view('admin.users.index', compact('users'));
    }

    public function create() {
        if (!auth()->user()->is_admin) {
            return redirect()->route('dashboard')->with('error', 'Not permitted.');
        }
        return view('admin.users.create');
    }

    public function store(Request $request) {
        if (!auth()->user()->is_admin) {
            return redirect()->route('dashboard')->with('error', 'Not permitted.');
        }
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        // Determine referral code
        $referralCode = $request->referral_code;

        // If no referral code passed from frontend, generate one
        if (empty($referralCode)) {
            do {
                $referralCode = strtoupper(Str::random(8));
            } while (User::where('referral_code', $referralCode)->exists());
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => $request->has('is_admin') ? 1 : 0,
            'referral_code' => $referralCode,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'User created.');
    }

    public function edit(User $user) {
        if (!auth()->user()->is_admin) {
            return redirect()->route('dashboard')->with('error', 'Not permitted.');
        }
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user) {
        if (!auth()->user()->is_admin) {
            return redirect()->route('dashboard')->with('error', 'Not permitted.');
        }
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->is_admin = $request->has('is_admin') ? 1 : 0;

        if ($request->filled('password')) {
            $user->password = \Hash::make($request->password);
        }

        // Save referral code if it's empty and provided
        if (empty($user->referral_code) && $request->filled('referral_code')) {
            $code = $request->referral_code;

            // Optional: validate uniqueness
            if (!User::where('referral_code', $code)->where('id', '!=', $user->id)->exists()) {
                $user->referral_code = $code;
            }
        }

        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'User updated.');
    }

    public function destroy(User $user) {
        if (!auth()->user()->is_admin) {
            return redirect()->route('dashboard')->with('error', 'Not permitted.');
        }
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted.');
    }
}
