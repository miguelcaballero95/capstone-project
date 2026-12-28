<?php

namespace App\Http\Controllers;

use App\EventCategory;
use App\Models\Event;
use App\OntarioCity;
use Illuminate\Http\Request;
use Inertia\Response;

class EventController extends Controller
{
    public function index(Request $request): Response
    {
        return inertia('events/vendor/index', $this->vendorEvents($request));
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
            $details['stands'] = $event->stands->map(function ($stand) {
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
            })->toArray();
        }

        return inertia('events/show', [
            'event' => $details,
        ]);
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
