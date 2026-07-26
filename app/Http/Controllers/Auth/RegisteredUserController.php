<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User; // <--- Siguraduhing narito ito
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        // Kukunin ang mga users na house owners / landlords
        $landlords = User::where('resident_type', 'owner')
            ->orderBy('name', 'asc')
            ->get(['id', 'name', 'purok_zone']);

        return view('auth.register', compact('landlords')); // <--- Ipinasa dito ang $landlords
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
            'purok_zone' => ['required', 'string'],
            'contact_number' => ['required', 'string', 'max:20'],
            'resident_type' => ['required', 'in:owner,tenant'],
            'landlord_id' => ['nullable', 'required_if:resident_type,tenant', 'exists:users,id'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'resident',
            'purok_zone' => $request->purok_zone,
            'contact_number' => $request->contact_number,
            'resident_type' => $request->resident_type,
            'landlord_id' => $request->resident_type === 'tenant' ? $request->landlord_id : null,
            'is_verified' => false,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
