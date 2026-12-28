<?php

namespace App\Http\Controllers;

use App\EventCategory;
use App\Models\Event;
use App\Models\Stand;
use App\Models\User;
use App\OntarioCity;
use Illuminate\Http\Request;
use Inertia\Response;

class EventController extends Controller
{
    private const PER_PAGE = 9;

    public function index(Request $request): Response
    {
        return inertia('events/index', $this->upcomingEvents($request));
    }

    public function show(Request $request, Event $event): Response
    {
        $isGuest = $request->user() === null;

        // Brings a guest back to this event after they log in or register.
        if ($isGuest) {
            redirect()->setIntendedUrl(route('events.show', $event));
        }

        $mapImage = $event->map_path ? "/storage/$event->map_path" : null;

        $details = [
            ...$this->mapEventSummary($event->toArray()),
            'map_path' => $mapImage,
            'location' => $event->location,
            'organizer' => [
                'id' => $event->user_id,
                'business_name' => $event->user->business_name,
            ],
        ];

        // Guests get neither the organizer email nor the stands.
        if (! $isGuest) {
            $details['organizer']['email'] = $event->user->email;
            /** @var User $user */
            $user = $request->user();

            $details['stands'] = $event->stands()
                ->with('applications')
                ->orderBy('id')
                ->get()
                ->map(function (Stand $stand) use ($user) {
                    // Only the viewer's own application is sent, never another vendor's.
                    $application = $user->role === 'vendor'
                        ? $stand->applications->firstWhere('user_id', $user->id)
                        : null;

                    return [
                        'id' => $stand->id,
                        'label' => $stand->label,
                        'size' => $stand->size,
                        'description' => $stand->description,
                        'applications' => [
                            'approved' => $stand->applications->where('status', 'approved')->count(),
                            'pending' => $stand->applications->where('status', 'pending')->count(),
                        ],
                        'application' => $application
                            ? ['id' => $application->id, 'status' => $application->status]
                            : null,
                    ];
                })
                ->toArray();
        }

        return inertia('events/show', [
            'event' => $details,
        ]);
    }

    /** @return array<string, mixed> */
    private function upcomingEvents(Request $request): array
    {
        // Getting filters and search params from the request
        $category = $request->query('category');
        $city = $request->query('city');
        $search = $request->query('search');

        $events = Event::query()
            ->whereDate('end_date', '>=', today())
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
            ->orderBy('start_date')
            ->orderBy('id')
            ->paginate(self::PER_PAGE)
            ->withQueryString()
            ->through(fn (Event $event) => $this->mapEventSummary($event->toArray()));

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
        ];
    }
}
