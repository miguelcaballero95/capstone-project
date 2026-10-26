<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class EventController extends Controller
{
    public function index(): Response
    {
        return inertia('events/index');
    }

    public function create(): Response
    {
        return inertia('events/create');
    }

    public function store(Request $request): RedirectResponse
    {

        dd($request->all());

        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'description' => ['nullable', 'string'],
        ]);

        Event::create($validatedData);

        return redirect()->route('events.index')->with('success', 'Event created successfully.');
    }
}
