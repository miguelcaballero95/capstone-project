<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function edit(): Response|RedirectResponse
    {
        if (Auth::user()->role === 'organizer') {
            return redirect()->route('dashboard.profile.edit');
        }

        return inertia('profile/edit');
    }

    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $request->validate([
            'firstName' => ['required', 'string', 'max:255'],
            'lastName' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'businessName' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $user->update([
            'first_name' => $request->firstName,
            'last_name' => $request->lastName,
            'email' => $request->email,
            'business_name' => $request->businessName,
            'description' => $request->description,
        ]);

        Inertia::flash('success', 'Profile updated successfully.');

        return redirect()->route($user->role === 'organizer' ? 'dashboard.profile.edit' : 'profile.edit');
    }
}
