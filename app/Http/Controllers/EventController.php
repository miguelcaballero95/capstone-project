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

        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'location' => ['required', 'string', 'max:255'],
            'startDate' => ['required', 'date'],
            'endDate' => ['required', 'date', 'after_or_equal:startDate'],
            'description' => ['nullable', 'string'],
        ]);

        Event::create($validatedData);

        return redirect()->route('events.index')->with('success', 'Event created successfully.');
    }
}
