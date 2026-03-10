<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewHostToAdmin;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Check if the user toggled "I want to list properties"
        $role = $request->has('is_host') ? 'host' : 'guest';

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $role,
            // Guests are approved by default, Hosts need admin approval
            'is_approved' => ($role === 'guest' ? true : false),
        ]);

        event(new Registered($user));

        Auth::login($user);

        // TRIGGER: Notify you (the admin) when a new Host registers
        if ($role === 'host') {
            // I have updated this to your real email so Hostinger won't block it
            Mail::to('staysync@codecraftprojects.com')->send(new NewHostToAdmin($user));
        }

        // Send them to the Traffic Controller in web.php
        return redirect(route('dashboard'));
    }
}