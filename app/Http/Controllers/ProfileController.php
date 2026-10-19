<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        return inertia('profile/edit');
    }

    public function update(Request $request)
    {
        dd($request->all());
    }
}
