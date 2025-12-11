<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // show login form
    public function showLogin()
    {
        return view('auth.login');
    }

    // process login
    public function login(Request $request)
    {
        // validate input
        $request->validate([
            'login' => 'required', // email or phone
            'password' => 'required',
        ]);

        // find user by email OR phone
        $user = User::where('email', $request->login)
                    ->orWhere('phone', $request->login)
                    ->first();

        if (!$user || !hash ::check($request->password, $user->password)) {
            return back()->withErrors([
                'login' => 'Invalid login or password.',
            ])->withInput();
        }

        // store user id in session
        $request->session()->put('user_id', $user->id);

        return redirect()->route('dashboard');
    }

    // logout
    public function logout(Request $request)
    {
        $request->session()->forget('user_id');
        return redirect()->route('login');
    }
}
