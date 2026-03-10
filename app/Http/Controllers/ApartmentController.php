<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Apartment;
use Illuminate\Http\Request;

class ApartmentController extends Controller
{
    /**
     * Display a listing of all apartments.
     */
    public function index()
    {
        // Get all apartments from the database
        $apartments = Apartment::latest()->get();
        
        // Return the view (We will create this file in resources/views/admin/apartments/index.blade.php)
        return view('admin.apartments.index', compact('apartments'));
    }

    /**
     * Show the form for creating a new apartment.
     */
    public function create()
    {
        return view('admin.apartments.create');
    }

    /**
     * Store a newly created apartment in the database.
     */
    public function store(Request $request)
    {
        // 1. Validate the input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'required|string|max:500',
            'price_per_night' => 'required|numeric|min:0',
            'status' => 'required|in:available,maintenance,occupied',
        ]);

        // 2. Create the apartment
        Apartment::create($validated);

        // 3. Redirect with a success message
        return redirect()->route('admin.apartments.index')
                         ->with('success', 'Apartment created successfully!');
    }

    /**
     * Show the form for editing the specified apartment.
     */
    public function edit($id)
    {
        // Find the apartment or show a 404 error if not found
        $apartment = Apartment::findOrFail($id);
        
        return view('admin.apartments.edit', compact('apartment'));
    }

    /**
     * Update the specified apartment in the database.
     */
    public function update(Request $request, $id)
    {
        $apartment = Apartment::findOrFail($id);

        // 1. Validate the input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'required|string|max:500',
            'price_per_night' => 'required|numeric|min:0',
            'status' => 'required|in:available,maintenance,occupied',
        ]);

        // 2. Update the record
        $apartment->update($validated);

        // 3. Redirect
        return redirect()->route('admin.apartments.index')
                         ->with('success', 'Apartment updated successfully!');
    }

    /**
     * Remove the specified apartment from the database.
     */
    public function destroy($id)
    {
        $apartment = Apartment::findOrFail($id);
        
        // Delete the apartment
        $apartment->delete();

        return redirect()->route('admin.apartments.index')
                         ->with('success', 'Apartment deleted successfully!');
    }
}