<?php

namespace App\Http\Controllers;

use App\EventCategory;
use App\Models\Event;
use App\Models\User;
use App\OntarioCity;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class EventController extends Controller
{
    public function index(Request $request): Response
    {
        $user = Auth::user();
        $events = [];

        // If the user is an organizer, fetch their events
        if ($user->role === 'organizer') {

            $events = $this->organizerEvents()
                ->where('end_date', '>=', now())
                ->orderBy('start_date', 'asc')
                ->get()
                ->toArray();

            $hasPastEvents = $user->events()
                ->where('end_date', '<', now())
                ->exists();

            $events = array_map(function ($event) {
                return $this->mapOrganizerEventSummary($event);
            }, $events);

            return inertia('events/organizer/index', [
                'events' => $events,
                'hasPastEvents' => $hasPastEvents,
            ]);

        } else {
            return inertia('events/vendor/index', $this->vendorEvents($request));
        }
    }

    public function past(): Response|RedirectResponse
    {
        Gate::authorize('create', Event::class);

        $events = $this->organizerEvents()
            ->where('end_date', '<', now())
            ->orderBy('start_date', 'desc')
            ->get()
            ->toArray();

        if (empty($events)) {
            return redirect()->route('events.index');
        }

        $events = array_map(function ($event) {
            return $this->mapOrganizerEventSummary($event);
        }, $events);

        return inertia('events/organizer/past-events', [
            'events' => $events,
        ]);
    }

    public function show(Request $request, Event $event): Response|RedirectResponse
    {
        Gate::authorize('view', $event);

        if ($request->user()?->role === 'organizer') {
            return redirect()->route('dashboard.events.show', $event);
        }

        $mapImage = $event->map_path ? "/storage/$event->map_path" : null;

        $event = [
            ...$this->mapEventSummary($event->toArray()),
            'map_path' => $mapImage,
            'location' => $event->location,
            'organizer' => [
                'id' => $event->user_id,
                'business_name' => $event->user->business_name,
                'email' => $event->user->email,
            ],
            'stands' => $event->stands->map(function ($stand) {
                $stand->load('applications');

                return [
                    'id' => $stand->id,
                    'label' => $stand->label,
                    'size' => $stand->size,
                    'description' => $stand->description,
                    'applications' => [
                        'approved' => $stand->applications->where('status', 'approved')->count(),
                        'pending' => $stand->applications->where('status', 'pending')->count(),
                    ],
                ];
            })->toArray(),
        ];

        return inertia('events/show', [
            'event' => $event,
        ]);
    }

    public function delete(Event $event): Response
    {
        Gate::authorize('update', $event);

        return inertia('events/organizer/delete', [
            'event' => [
                'id' => $event->id,
                'name' => $event->name,
                'stands' => $event->stands->count(),
                'applications' => $event->stands->sum(fn ($stand) => $stand->applications->count()),
            ],
        ]);
    }

    public function destroy(Event $event): RedirectResponse
    {
        Gate::authorize('update', $event);

        $event->delete();

        Inertia::flash('success', 'Event deleted successfully.');

        return redirect()->route('events.index');
    }

    /** @return array<string, mixed> */
    private function vendorEvents(Request $request): array
    {
        // Getting filters and search params from the request
        $category = $request->query('category');
        $city = $request->query('city');
        $search = $request->query('search');

        $events = Event::where('end_date', '>=', now())
            ->when($category, function ($query) use ($category) {
                $query->where('category', $category);
            })
            ->when($city, function ($query) use ($city) {
                $query->where('city', $city);
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%$search%")
                        ->orWhere('description', 'like', "%$search%");
                });
            })
            ->orderBy('start_date', 'asc')
            ->get()->toArray();

        $events = array_map(function ($event) {
            return $this->mapEventSummary($event);
        }, $events);

        return [
            'events' => $events,
            'categories' => EventCategory::getArray(),
            'cities' => OntarioCity::getArray(),
            'selectedCategory' => $category,
            'selectedCity' => $city,
            'search' => $search,
        ];
    }

    /**
     * @param  array<string, mixed>  $event
     * @return array<string, mixed>
     */
    private function mapEventSummary(array $event): array
    {
        $city = OntarioCity::tryFrom($event['city'])?->label() ?? $event['city'];
        $category = EventCategory::tryFrom($event['category'])?->label() ?? $event['category'];
        $image = $event['image_path'] ? "/storage/{$event['image_path']}" : null;

        $missing = $this->missingDetails($event);

        $startDate = date('M j, Y', strtotime($event['start_date']));
        $endDate = date('M j, Y', strtotime($event['end_date']));

        $dates = $startDate === $endDate ? $startDate : "$startDate - $endDate";

        return [
            'id' => $event['id'],
            'name' => $event['name'],
            'dates' => $dates,
            'city' => $city,
            'description' => $event['description'],
            'image_path' => $image,
            'category' => $category,
            'is_complete' => $missing === [],
        ];
    }

    /**
     * @return HasMany<Event, User>
     */
    private function organizerEvents(): HasMany
    {
        return Auth::user()->events()
            ->with('stands')
            ->withCount([
                'stands',
                'stands as taken_stands_count' => fn ($query) => $query->whereHas(
                    'applications',
                    fn ($query) => $query->where('status', 'approved')
                ),
            ]);
    }

    /**
     * @param  array<string, mixed>  $event
     * @return array<string, mixed>
     */
    private function mapOrganizerEventSummary(array $event): array
    {
        return [
            ...$this->mapEventSummary($event),
            'stands_count' => $event['stands_count'],
            'taken_stands_count' => $event['taken_stands_count'],
        ];
    }

    /**
     * @param  array<string, mixed>  $event
     * @return list<string>
     */
    private function missingDetails(array $event): array
    {
        $required = [
            'name' => 'Name',
            'start_date' => 'Dates',
            'end_date' => 'Dates',
            'city' => 'City',
            'category' => 'Category',
            'description' => 'Description',
            'image_path' => 'Featured image',
            'location' => 'Location',
            'map_path' => 'Venue map image',
            'stands' => 'Stands',
        ];

        $missing = [];

        foreach ($required as $field => $label) {
            if (empty($event[$field])) {
                $missing[] = $label;
            }
        }

        return array_values(array_unique($missing));
    }
}
