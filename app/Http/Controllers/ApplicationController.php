<?php

namespace App\Http\Controllers;

use App\EventCategory;
use App\Models\Application;
use App\Models\Stand;
use App\OntarioCity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): Response|RedirectResponse
    {
        if (Auth::user()->role === 'organizer') {
            return redirect()->route('dashboard.applications.index');
        }

        return inertia('applications/index', [
            'applications' => $this->getVendorApplications($request),
            'selectedStatus' => $request->query('status', null),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): Response|RedirectResponse
    {
        Gate::authorize('create', Application::class);

        $stand = Stand::with('event')->findOrFail($request->integer('stand_id'));

        if (Auth::user()->applications()->where('stand_id', $stand->id)->exists()) {
            $application = Auth::user()->applications()->where('stand_id', $stand->id)->first();

            return redirect()->route('applications.show', $application);
        }

        // The event page shows the stand as taken.
        if ($stand->isTaken()) {
            return redirect()->route('events.show', $stand->event);
        }

        $event = $stand->event;

        $event = $stand->event;
        $featuredImageUrl = $event->image_path ? "/storage/$event->image_path" : null;
        $mapImageUrl = $event->map_path ? "/storage/$event->map_path" : null;
        $startDate = date('M j, Y', strtotime($event['start_date']));
        $endDate = date('M j, Y', strtotime($event['end_date']));

        $dates = $startDate === $endDate ? $startDate : "$startDate - $endDate";

        $stand = [
            'id' => $stand->id,
            'label' => $stand->label,
            'size' => $stand->size,
            'description' => $stand->description,
        ];
        $event = [
            'id' => $event->id,
            'name' => $event->name,
            'dates' => $dates,
            'image_path' => $featuredImageUrl,
            'map_path' => $mapImageUrl,
            'location' => $event->location,
            'city' => OntarioCity::tryFrom($event->city)?->label(),
            'category' => EventCategory::tryFrom($event->category)?->label(),
            'organizer' => [
                'id' => $event->user_id,
                'business_name' => $event->user->business_name,
                'email' => $event->user->email,
            ],
        ];

        return inertia('applications/vendor/create', [
            'stand' => $stand,
            'event' => $event,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Application::class);

        $validatedData = $request->validate([
            'stand_id' => 'required|integer|exists:stands,id',
            'message' => 'required|string|max:1000',
        ]);

        $takenStand = DB::transaction(function () use ($validatedData) {
            // Waits for a decision being made on this stand.
            $stand = Stand::query()->whereKey($validatedData['stand_id'])->lockForUpdate()->firstOrFail();

            if ($stand->isTaken()) {
                return $stand;
            }

            Auth::user()->applications()->create($validatedData);

            return null;
        });

        if ($takenStand) {
            return redirect()->route('events.show', $takenStand->event);
        }

        Inertia::flash('success', 'Application submitted successfully.');

        return redirect()->route('applications.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Application $application): Response|RedirectResponse
    {
        Gate::authorize('view', $application);

        if (Auth::user()->role === 'organizer') {
            return redirect()->route('dashboard.applications.show', $application);
        }

        $stand = $application->stand;
        $event = $stand->event;

        $event = $stand->event;
        $featuredImageUrl = $event->image_path ? "/storage/$event->image_path" : null;
        $mapImageUrl = $event->map_path ? "/storage/$event->map_path" : null;
        $startDate = date('M j, Y', strtotime($event['start_date']));
        $endDate = date('M j, Y', strtotime($event['end_date']));

        $dates = $startDate === $endDate ? $startDate : "$startDate - $endDate";

        $stand = [
            'id' => $stand->id,
            'label' => $stand->label,
            'size' => $stand->size,
            'description' => $stand->description,
        ];
        $event = [
            'id' => $event->id,
            'name' => $event->name,
            'dates' => $dates,
            'image_path' => $featuredImageUrl,
            'map_path' => $mapImageUrl,
            'location' => $event->location,
            'city' => OntarioCity::tryFrom($event->city)?->label(),
            'category' => EventCategory::tryFrom($event->category)?->label(),
            'organizer' => [
                'id' => $event->user_id,
                'business_name' => $event->user->business_name,
                'email' => $event->user->email,
            ],
        ];

        $application = [
            'id' => $application->id,
            'stand_id' => $application->stand_id,
            'user_id' => $application->user_id,
            'message' => $application->message,
            'status' => $application->status,
            'submitted_at' => $application->created_at->format('M j, Y'),
        ];

        return inertia('applications/show', [
            'application' => $application,
            'stand' => $stand,
            'event' => $event,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Application $application): Response
    {
        Gate::authorize('update', $application);

        $stand = $application->stand;
        $event = $stand->event;

        $event = $stand->event;
        $featuredImageUrl = $event->image_path ? "/storage/$event->image_path" : null;
        $mapImageUrl = $event->map_path ? "/storage/$event->map_path" : null;
        $startDate = date('M j, Y', strtotime($event['start_date']));
        $endDate = date('M j, Y', strtotime($event['end_date']));

        $dates = $startDate === $endDate ? $startDate : "$startDate - $endDate";

        $stand = [
            'id' => $stand->id,
            'label' => $stand->label,
            'size' => $stand->size,
            'description' => $stand->description,
        ];
        $event = [
            'id' => $event->id,
            'name' => $event->name,
            'dates' => $dates,
            'image_path' => $featuredImageUrl,
            'map_path' => $mapImageUrl,
            'location' => $event->location,
            'city' => OntarioCity::tryFrom($event->city)?->label(),
            'category' => EventCategory::tryFrom($event->category)?->label(),
            'organizer' => [
                'id' => $event->user_id,
                'business_name' => $event->user->business_name,
                'email' => $event->user->email,
            ],
        ];

        $application = [
            'id' => $application->id,
            'stand_id' => $application->stand_id,
            'user_id' => $application->user_id,
            'message' => $application->message,
            'status' => $application->status,
            'submitted_at' => $application->created_at->format('M j, Y'),
        ];

        return inertia('applications/vendor/edit', [
            'stand' => $stand,
            'event' => $event,
            'application' => $application,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Application $application): RedirectResponse
    {
        Gate::authorize('update', $application);

        $validatedData = $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $application->update($validatedData);

        Inertia::flash('success', 'Application updated successfully.');

        return redirect()->route('applications.show', $application);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Application $application): RedirectResponse
    {
        Gate::authorize('delete', $application);
        $application->delete();

        Inertia::flash('success', 'Application deleted successfully.');

        return redirect()->route('applications.index');
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function getVendorApplications(Request $request): array
    {
        $status = $request->query('status');
        $status = in_array($status, ['pending', 'approved', 'rejected']) ? $status : null;

        $applications = Auth::user()
            ->applications()
            ->when($status, fn ($query) => $query->where('status', $status))
            ->get();
        $response = [];

        foreach ($applications as $application) {
            $response[] = $this->formattedApplication($application);
        }

        return $response;
    }

    /**
     * Summary of formattedApplication
     *
     * @return array<string, mixed>
     */
    private function formattedApplication(Application $application): array
    {
        return [
            'id' => $application->id,
            'stand_id' => $application->stand_id,
            'user_id' => $application->user_id,
            'message' => $application->message,
            'status' => $application->status,
            'submitted_at' => $application->created_at->format('M j, Y'),
            'stand' => [
                'id' => $application->stand->id,
                'label' => $application->stand->label,
                'size' => $application->stand->size,
                'description' => $application->stand->description,
            ],
            'event' => [
                'id' => $application->stand->event->id,
                'name' => $application->stand->event->name,
            ],
        ];
    }
}
