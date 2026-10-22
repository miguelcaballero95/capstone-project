<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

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
        ]);
    }

    public function update(Request $request)
    {
        dd($request->all());
    }
}
