<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

class CompanyRegisterController extends Controller
{
    public function index()
    {
        return view('auth.company-register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'company_name' => 'required|string|max:255',
            'email'        => 'required|email|unique:users,email',
            'password'     => 'required|min:6',
            'website'      => 'nullable|string|max:255',
            'phone'        => 'required|string|max:20',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Create User
        $user = User::create([
            'full_name' => $request->company_name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'user_type' => 2, // 2 = Company
        ]);

        return redirect()->route('login')->with('success', 'Company registered successfully.');
    }
}
