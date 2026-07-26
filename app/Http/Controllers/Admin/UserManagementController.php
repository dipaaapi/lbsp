<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    private function authorizeAccess()
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();

        if (!$user) {
            abort(401, 'Unauthenticated.');
        }

        if (!in_array($user->role, ['developer', 'admin']) && !$user->can_manage_users) {
            abort(403, 'Wala kang pahintulot na ma-access ang User Accounts Management page.');
        }

        return $user;
    }

    public function index()
    {
        $this->authorizeAccess();

        $users = User::orderBy('id', 'desc')->get();
        $totalAccountCount = User::count();

        return view('admin.users.index', compact('users', 'totalAccountCount'));
    }

    public function update(Request $request, User $user)
    {
        $currentUser = $this->authorizeAccess();

        // Access Control Rules
        if ($user->role === 'developer' && $currentUser->id !== $user->id) {
            return redirect()->back()->with('error', 'Hindi pwedeng i-edit ang Master Developer account.');
        }

        if ($currentUser->role === 'admin' && in_array($user->role, ['developer', 'admin']) && $currentUser->id !== $user->id) {
            return redirect()->back()->with('error', 'Ang Admin ay hindi pwedeng mag-edit ng Developer o kapwa Admin account.');
        }

        if ($currentUser->can_manage_users && !in_array($currentUser->role, ['developer', 'admin'])) {
            if (in_array($user->role, ['developer', 'admin'])) {
                return redirect()->back()->with('error', 'Wala kang sapat na permiso para i-edit ang Developer o Admin accounts.');
            }
        }

        $validated = $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'email'          => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'contact_number' => ['nullable', 'string', 'max:20'],
            'purok_zone'     => ['nullable', 'string', 'max:100'],
            'role'           => ['required', 'string', Rule::in(['developer', 'admin', 'chairman', 'secretary', 'resident'])],
        ]);

        // Proteksyon: Developer lang ang pwedeng mag-assign ng 'developer' o 'admin' role
        if (in_array($validated['role'], ['developer', 'admin']) && $currentUser->role !== 'developer') {
            unset($validated['role']);
        }

        // Explicit boolean casting para sa delegation flag
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->contact_number = $validated['contact_number'] ?? null;
        $user->purok_zone = $validated['purok_zone'] ?? null;
        if (isset($validated['role'])) {
            $user->role = $validated['role'];
        }
        
        // Pilitin nitong ma-toggle ang boolean flag true/false
        $user->can_manage_users = $request->has('can_manage_users') ? 1 : 0;
        $user->save();

        return redirect()->back()->with('success', "Matagumpay na na-update ang account ni '{$user->name}'!");
    }

    public function destroy(User $user)
    {
        $currentUser = $this->authorizeAccess();

        if (in_array($user->role, ['developer', 'admin'])) {
            return redirect()->back()->with('error', 'Protektado ang Developer at Admin accounts. Hindi ito pwedeng burahin.');
        }

        if ($currentUser->id === $user->id) {
            return redirect()->back()->with('error', 'Pumunta sa Profile page kung gusto mong burahin ang sarili mong account.');
        }

        $userName = $user->name;
        $user->delete();

        return redirect()->back()->with('success', "Na-delete na ang account ni '{$userName}'.");
    }
}