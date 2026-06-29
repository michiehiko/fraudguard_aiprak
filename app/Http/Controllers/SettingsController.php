<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class SettingsController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $allUsers = Auth::user()->isAdmin() ? User::orderBy('name')->get() : collect();
        return view('settings', compact('user', 'allUsers'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $data = $request->validate([
            'name'  => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email,' . $user->id],
        ]);

        $user->update($data);
        AuditLogger::record('settings.profile_updated', "User {$user->name} updated their profile.");

        return back()->with('success', 'Profile updated.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password'         => ['required', 'confirmed', Password::min(8)],
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Current password is incorrect.']);
        }

        $user->update(['password' => Hash::make($request->password)]);
        AuditLogger::record('settings.password_changed', "User {$user->name} changed their password.");

        return back()->with('success', 'Password changed successfully.');
    }

    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'name'      => ['required', 'string', 'max:100'],
            'email'     => ['required', 'email', 'unique:users,email,' . $user->id],
            'role'      => ['required', 'in:admin,analyst,expert'],
            'is_active' => ['required', 'boolean'],
        ]);

        $user->update($data);
        AuditLogger::record('admin.user_updated', "Admin updated user {$user->name}.", 'User', $user->id);

        return back()->with('success', "User {$user->name} updated.");
    }

    public function createUser(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'password' => ['required', Password::min(8)],
            'role'     => ['required', 'in:admin,analyst,expert'],
        ]);

        $user = User::create([...$data, 'password' => Hash::make($data['password'])]);
        AuditLogger::record('admin.user_created', "Admin created user {$user->name}.", 'User', $user->id);

        return back()->with('success', "User {$user->name} created.");
    }
}
