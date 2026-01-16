<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function __construct()
    {
        // Keep login accessible to guests only
        // $this->middleware('guest')->except('logout');
    }

    // Show login form
    public function index()
    {
        // Point to your themed Blade login page
        return view('login');
    }

    // Process login
    public function doLogin(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Return JSON with redirect URL
            return response()->json([
                'success' => true,
                'message' => 'Login successful!',
                'redirect' => url('/index/')
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid username or password.'
        ], 422);
    }


    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}

