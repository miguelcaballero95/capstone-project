<?php

namespace App\Http\Controllers\Dashboard;

use App\EventCategory;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRequest;
use App\Models\Event;
use App\Models\User;
use App\OntarioCity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Inertia\Inertia;
use Inertia\Response;

class DashboardEventController extends Controller
{
    private const PER_PAGE = 10;

    public function index(Request $request): Response
    {
        /** @var User $user */
        $user = $request->user();
        $isPast = $request->query('period') === 'past';

        $events = $user->events()
            ->whereDate('end_date', $isPast ? '<' : '>=', today())
            ->withCount([
                'stands',
                'stands as taken_stands_count' => fn ($query) => $query->whereHas(
                    'applications',
                    fn ($query) => $query->where('status', 'approved')
                ),
            ])
            ->orderBy('start_date', $isPast ? 'desc' : 'asc')
            ->orderBy('id')
            ->paginate(self::PER_PAGE)
            ->withQueryString()
            ->through(fn (Event $event) => $this->row($event));

        return inertia('dashboard/events/index', [
            'events' => $events,
            'period' => $isPast ? 'past' : 'upcoming',
            'hasPastEvents' => $user->events()->whereDate('end_date', '<', today())->exists(),
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', Event::class);

        return inertia('dashboard/events/create', [
            'categories' => EventCategory::getArray(),
            'cities' => OntarioCity::getArray(),
        ]);
    }

    public function store(StoreEventRequest $request): RedirectResponse
    {
        Gate::authorize('create', Event::class);

        /** @var User $user */
        $user = $request->user();
        $validatedData = $request->validated();

        DB::transaction(function () use ($user, $validatedData) {
            $event = $user->events()->create([
                'name' => $validatedData['name'],
                'location' => $validatedData['location'],
                'city' => $validatedData['city'],
                'start_date' => $validatedData['startDate'],
                'end_date' => $validatedData['endDate'],
                'category' => $validatedData['category'],
                'description' => $validatedData['description'] ?? null,
                'image_path' => $validatedData['featuredImage'] ?? null
                    ? $validatedData['featuredImage']->store('events', 'public')
                    : null,
                'map_path' => $validatedData['mapImage'] ?? null
                    ? $validatedData['mapImage']->store('events', 'public')
                    : null,
            ]);

            $event->stands()->createMany(array_map(function ($stand) {
                return [
                    'label' => $stand['label'],
                    'size' => $stand['size'] ?? null,
                    'description' => $stand['description'] ?? null,
                ];
            }, $validatedData['stands'] ?? []));
        });

        Inertia::flash('success', 'Event created successfully.');

        return redirect()->route('dashboard.events.index');
    }

    /**
     * Only what the table shows is sent to the frontend.
     *
     * @return array{id: int, name: string, dates: string, city: string, category: string, stands_count: int, taken_stands_count: int, is_complete: bool}
     */
    private function row(Event $event): array
    {
        $startDate = date('M j, Y', (int) strtotime((string) $event->getAttribute('start_date')));
        $endDate = date('M j, Y', (int) strtotime((string) $event->getAttribute('end_date')));

        $city = (string) $event->getAttribute('city');
        $category = (string) $event->getAttribute('category');
        $standsCount = (int) $event->getAttribute('stands_count');

        $required = ['name', 'start_date', 'end_date', 'city', 'category', 'description', 'image_path', 'location', 'map_path'];
        $isComplete = $standsCount > 0
            && collect($required)->every(fn (string $field) => ! empty($event->getAttribute($field)));

        return [
            'id' => (int) $event->getKey(),
            'name' => (string) $event->getAttribute('name'),
            'dates' => $startDate === $endDate ? $startDate : "$startDate - $endDate",
            'city' => OntarioCity::tryFrom($city)?->label() ?? $city,
            'category' => EventCategory::tryFrom($category)?->label() ?? $category,
            'stands_count' => $standsCount,
            'taken_stands_count' => (int) $event->getAttribute('taken_stands_count'),
            'is_complete' => $isComplete,
        ];
    }
}
