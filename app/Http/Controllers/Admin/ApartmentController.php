<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Apartment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewPropertyToAdmin;
use App\Mail\PropertyApprovedToHost;

class ApartmentController extends Controller
{
    /**
     * Display a listing of properties.
     */
    public function index()
    {
        if (Auth::user()->role === 'admin') {
            // Super Admin sees all listings and who owns them
            $apartments = Apartment::with('user')->latest()->get();
            return view('admin.apartments.index', compact('apartments'));
        } else {
            // Host sees only their own listings
            $apartments = Apartment::where('user_id', Auth::id())->latest()->get();
            return view('host.apartments.index', compact('apartments'));
        }
    }

    /**
     * Show the form for creating a new property.
     */
    public function create()
    {
        // Security: Only approved hosts can list properties
        if (!Auth::user()->is_approved) {
            return view('host.unauthorized', [
                'message' => 'Your host account is currently pending admin verification. You will be able to list properties once approved.'
            ]);
        }

        return view('host.apartments.create');
    }

    /**
     * Store a newly created property.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'address' => 'required|string|max:500',
            'price_per_night' => 'required|numeric|min:1',
            'status' => 'required|in:available,maintenance',
            'images' => 'required|array|min:1',
            'images.*' => 'required|image|mimes:jpeg,png,jpg|max:12288', // 12MB limit
        ]);

        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imagePaths[] = $image->store('apartments', 'public');
            }
        }

        $apartment = Apartment::create([
            'name' => $request->name,
            'description' => $request->description,
            'address' => $request->address,
            'price_per_night' => $request->price_per_night,
            'status' => $request->status,
            'user_id' => Auth::id(),
            'images' => $imagePaths,
            'is_approved' => false, // New listings require admin approval
        ]);

        // TRIGGER: Notify Admin of new listing
        Mail::to('staysync@codecraftprojects.com')->send(new NewPropertyToAdmin($apartment));

        return redirect()->route('host.apartments.index')->with('success', 'Property submitted! It will go live once verified by Admin.');
    }

    /**
     * Show form to edit property.
     */
    public function edit($id)
    {
        $apartment = Apartment::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        return view('host.apartments.edit', compact('apartment'));
    }

    /**
     * Update property details.
     */
    public function update(Request $request, $id)
    {
        $apartment = Apartment::where('id', $id)->where('user_id', Auth::id())->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'address' => 'required|string',
            'price_per_night' => 'required|numeric|min:1',
            'status' => 'required|in:available,maintenance',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg|max:12288',
        ]);

        if ($request->hasFile('images')) {
            // Delete old images
            if ($apartment->images) {
                foreach ($apartment->images as $old) { Storage::disk('public')->delete($old); }
            }
            $newPaths = [];
            foreach ($request->file('images') as $img) { $newPaths[] = $img->store('apartments', 'public'); }
            $apartment->images = $newPaths;
        }

        $apartment->update($request->only(['name', 'description', 'address', 'price_per_night', 'status', 'ical_import_url']));
        $apartment->save();

        return redirect()->route('host.apartments.index')->with('success', 'Property updated.');
    }

    /**
     * Delete property.
     */
    public function destroy($id)
    {
        $apartment = Apartment::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        if ($apartment->images) {
            foreach ($apartment->images as $img) { Storage::disk('public')->delete($img); }
        }
        $apartment->delete();
        return redirect()->route('host.apartments.index')->with('success', 'Property removed.');
    }

    /**
     * Admin Logic: Approve or Revoke a listing.
     */
    public function toggleApartmentApproval($id)
    {
        $apartment = Apartment::with('user')->findOrFail($id);
        $apartment->is_approved = !$apartment->is_approved;
        $apartment->save();

        if ($apartment->is_approved) {
            // TRIGGER: Notify Host that listing is live
            Mail::to($apartment->user->email)->send(new PropertyApprovedToHost($apartment));
        }

        return back()->with('success', 'Listing status updated.');
    }

    /**
     * Admin Logic: Approve or Revoke a Host account.
     */
    public function toggleUserApproval($id)
    {
        $user = User::findOrFail($id);
        $user->is_approved = !$user->is_approved;
        $user->save();
        return back()->with('success', 'User verification status updated.');
    }

    /**
     * Host Logic: Update cleaning status.
     */
    public function updateCleaningStatus(Request $request, $id)
    {
        $apartment = Apartment::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $request->validate(['cleaning_status' => 'required|in:clean,dirty,cleaning']);
        
        $apartment->cleaning_status = $request->cleaning_status;
        $apartment->save();

        return back()->with('success', 'Status updated to ' . strtoupper($request->cleaning_status));
    }

    /**
     * Admin Logic: Manage Users View.
     */
    public function manageUsers()
    {
        $hosts = User::where('role', 'host')->latest()->get();
        $customers = User::where('role', 'guest')->latest()->get();
        return view('admin.users.index', compact('hosts', 'customers'));
    }
}