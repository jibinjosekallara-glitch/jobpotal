<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class RegisterController extends Controller
{
    // Show registration page
    public function index()
    {
        return view('login');
    }

    // Handle registration
    public function register(Request $request)
    {
        // Validate input
        $validator = Validator::make($request->all(), [
            'full_name' => 'required|string|max:150',
            'username'  => 'required|string|max:100|unique:users,username',
            'email'     => 'required|email|max:150|unique:users,email',
            'phone'     => 'required|string|max:20',
            'password'  => 'required|min:6',
            'experience'=> 'nullable|string|max:50',
            'skills'    => 'nullable|string|max:255',
            'photo'     => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:2048',
            'usertype'  => 'required|in:1,2'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $filePath = null;
            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                $fileName = time() . '_' . $file->getClientOriginalName();
                $filePath = $file->storeAs('uploads/profile', $fileName, 'public');
            }

        // Insert into DB
        DB::table('users')->insert([
            'full_name'  => $request->full_name,
            'username'   => $request->username,
            'email'      => $request->email,
            'phone'      => $request->phone,
            'password'   => Hash::make($request->password),
            'experience' => $request->experience,
            'skills'     => $request->skills,
            'photo'      => $filePath,
            'usertype'   => $request->usertype,
            'createtime' => time(),
            'createip'   => $request->ip(),
            'status'     => 1,
        ]);

        return response()->json([
            'message' => 'Registration successfull'
        ], 200);
    }
}
