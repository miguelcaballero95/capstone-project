<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        $categories = [
            ['value' => 'food', 'label' => 'Food & Beverage'],
            ['value' => 'crafts', 'label' => 'Arts & Crafts'],
            ['value' => 'clothing', 'label' => 'Clothing & Accessories'],
            ['value' => 'home', 'label' => 'Home & Decor'],
            ['value' => 'health', 'label' => 'Health & Beauty'],
            ['value' => 'other', 'label' => 'Other'],
        ];

        return inertia('profile/edit', [
            'categories' => $categories,
            'success' => session('success'),
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'firstName' => ['required', 'string', 'max:255'],
            'lastName' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'businessName' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $user->update([
            'firstName' => $request->firstName,
            'lastName' => $request->lastName,
            'email' => $request->email,
            'businessName' => $request->businessName,
            'category' => $request->category,
            'description' => $request->description,
        ]);

        return redirect()->route('profile.edit')->with('success', 'Profile updated successfully.');
    }
}
