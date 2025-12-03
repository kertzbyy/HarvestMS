<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Staff;

class StaffController extends Controller
{
    // List all staff
    public function index()
    {
        $staff = Staff::all();
        return view('Staff.index', compact('staff'));
    }

    // Show create form
    public function create()
    {
        return view('Staff.create');
    }

    // Store new staff
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'address'        => 'required|string|max:255',
            'contact_number' => 'required|string|max:20',
            'role'           => 'required|string|max:50',
        ]);

        Staff::create($validated);

        return redirect()->route('staff.index')
                         ->with('success', 'Staff added successfully.');
    }

    // Show staff details
    public function show(Staff $staff)
    {
        return view('Staff.show', compact('staff'));
    }

    // Show edit form
    public function edit(Staff $staff)
    {
        return view('Staff.edit', compact('staff'));
    }

    // Update staff
    public function update(Request $request, Staff $staff)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'address'        => 'required|string|max:255',
            'contact_number' => 'required|string|max:20',
            'role'           => 'required|string|max:50',
        ]);

        $staff->update($validated);

        return redirect()->route('staff.index')
                         ->with('success', 'Staff updated successfully.');
    }

    // Delete staff
    public function destroy(Staff $staff)
    {
        $staff->delete();

        return redirect()->route('staff.index')
                         ->with('success', 'Staff deleted successfully.');
    }
    
}
