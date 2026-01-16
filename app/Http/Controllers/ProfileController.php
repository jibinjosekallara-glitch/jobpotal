<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;   // <-- Required
use App\Models\User;

class ProfileController extends Controller
{
    /**
     * Show the logged-in user's profile.
     */
    public function show()
    {
        $user = User::find(Auth::id()); // ORM fetch

        // Redirect based on user type
        if ($user->usertype == 1) {
           // return redirect()->route('profile.seeker');
        } elseif ($user->usertype == 2) {
            //return redirect()->route('profile.company');
        }

        return view('profile', compact('user'));
    }

    /**
     * Show Seeker Profile
     */
    public function seekerProfile()
    {
        $user = User::find(Auth::id());

        return view('seeker_profile', compact('user'));
    }

    /**
     * Show Company Profile
     */
    public function companyProfile()
    {
        $user = User::find(Auth::id());

        return view('company.company_profile', compact('user'));
    }

    /**
     * Update the logged-in user's profile.
     */
    public function update(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:150',
            'username' => 'nullable|string|max:100|unique:users,username,' . Auth::id(),
            'phone'    => 'nullable|string|max:20',
            'experience' => 'nullable|string|max:50',
            'skills'     => 'nullable|string|max:255',
        ]);

        $user = User::find(Auth::id());

        // Update fields
        $user->name       = $request->name;
        $user->username   = $request->username;
        $user->phone      = $request->phone;

        if ($user->usertype == 1) {
            $user->experience = $request->experience;
            $user->skills     = $request->skills;
            // $filePath = null;
            // if ($request->hasFile('photo')) {
            //     $file = $request->file('photo');
            //     $fileName = time() . '_' . $file->getClientOriginalName();
            //     $filePath = $file->storeAs('uploads/profile', $fileName, 'public');
            // }
        }

        $user->save(); // ORM save

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }
    
}
