<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Volunteer;

class VolunteerController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $volunteer = $user->volunteer;

        return view('profile', compact('user', 'volunteer'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        $volunteer = $user->volunteer ?? new Volunteer();

        $validatedUser = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8',
        ]);

        $validatedVolunteer = $request->validate([
            'domicile' => 'required|string|max:255',
            'interest' => 'nullable|string|max:255',
            'birth_date' => 'required|date',
            'profession' => 'required|string|max:255',
            'institute' => 'nullable|string|max:255',
            'gender' => 'required|in:male,female,other',
            'phone' => 'nullable|string|max:20',
            'description' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'cv' => 'nullable|mimes:pdf,doc,docx|max:4096',
        ]);

        $user->name = $validatedUser['first_name'] . ' ' . $validatedUser['last_name'];
        $user->email = $validatedUser['email'];

        if (!empty($validatedUser['password'])) {
            $user->password = bcrypt($validatedUser['password']);
        }
        $user->save();

        if ($request->hasFile('photo')) {
            $validatedVolunteer['profile_photo'] = $request->file('photo')->store('photos', 'public');
        }

        if ($request->hasFile('cv')) {
            $validatedVolunteer['cv'] = $request->file('cv')->store('cvs', 'public');
        }

        $volunteer->fill($validatedVolunteer);
        $volunteer->save();

        $user->volunteer()->associate($volunteer);
        $user->save();



        return redirect()->route('home')->with('succes', 'Berhasil!');
    }

}
