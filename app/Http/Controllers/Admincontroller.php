<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin');
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        // Validate input with new fields
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|max:255',
            'password' => 'nullable|string|min:6',
            'image' => 'nullable|image|max:2048',
            'address' => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:50',
            'sex' => 'nullable|string|max:10',
            'age' => 'nullable|integer|min:0|max:150',
            'birthdate' => 'nullable|date',
        ]);

        // Update fields except password and image
        foreach (['name', 'email', 'address', 'contact_number', 'sex', 'age', 'birthdate'] as $field) {
            if (array_key_exists($field, $validated)) {
                $user->$field = $validated[$field];
            }
        }

        // Update password if provided
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        // Update image if uploaded
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('image', 'public');
            $user->image = $path;
        }

        // Save all changes to user
        $user->save();

        return back()->with('success', 'Profile updated successfully!');
    }
}
