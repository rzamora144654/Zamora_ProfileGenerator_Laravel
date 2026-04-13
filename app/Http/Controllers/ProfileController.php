<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        // Retrieve profiles from session, default to empty array
        $profiles = session()->get('profiles', []);
        return view('profile', compact('profiles'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer|min:1',
            'program' => 'required|string|max:255',
            'email' => 'required|email',
            'gender' => 'required|in:male,female',
            'hobbies' => 'required|string',
            'biography' => 'required|string'
        ]);

        $hobbiesList = array_filter(array_map('trim', explode(',', $validated['hobbies'])));
        if (count($hobbiesList) < 5) {
            return back()->withErrors(['hobbies' => 'Please provide at least 5 hobbies separated by commas.'])->withInput();
        }

        $profiles = session()->get('profiles', []);
        $profiles[] = $validated;
        session()->put('profiles', $profiles);

        return redirect()->route('profile.index')->with('success', 'Profile added successfully!');
    }

    public function clear()
    {

        session()->forget('profiles');
        return redirect()->route('profile.index')->with('success', 'All profiles have been cleared.');
    }
}
