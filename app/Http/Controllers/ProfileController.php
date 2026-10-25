<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Inertia\Response;

class ProfileController extends Controller
{
    public function edit(): Response
    {
        $categories = [
            ['value' => 'Food & Beverage', 'label' => 'Food & Beverage'],
            ['value' => 'Arts & Crafts', 'label' => 'Arts & Crafts'],
            ['value' => 'Clothing & Accessories', 'label' => 'Clothing & Accessories'],
            ['value' => 'Home & Decor', 'label' => 'Home & Decor'],
            ['value' => 'Health & Beauty', 'label' => 'Health & Beauty'],
            ['value' => 'Other', 'label' => 'Other'],
        ];

        return inertia('profile/edit', [
            'categories' => $categories,
            'success' => session('success'),
        ]);
    }

    public function update(Request $request): RedirectResponse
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
            'first_name' => $request->firstName,
            'last_name' => $request->lastName,
            'email' => $request->email,
            'business_name' => $request->businessName,
            'category' => $request->category,
            'description' => $request->description,
        ]);

        return redirect()->route('profile.edit')->with('success', 'Profile updated successfully.');
    }
}
