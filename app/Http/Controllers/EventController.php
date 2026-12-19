<?php

namespace App\Http\Controllers;

use App\EventCategory;
use App\Models\Event;
use App\Models\User;
use App\OntarioCity;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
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

    public function show(Event $event): Response
    {
        Gate::authorize('view', $event);

        $mapImage = $event->map_path ? "/storage/$event->map_path" : null;
        $isPastEvent = $event->end_date < now();

        $event = [
            ...$this->mapEventSummary($event->toArray()),
            'map_path' => $mapImage,
            'location' => $event->location,
            'organizer' => [
                'id' => $event->user_id,
                'business_name' => $event->user->business_name,
                'email' => $event->user->email,
            ],
            'isPastEvent' => $isPastEvent,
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

    public function create(): Response
    {
        Gate::authorize('create', Event::class);

        $categories = array_map(fn ($category) => [
            'value' => $category->value,
            'label' => $category->label()], EventCategory::cases()
        );

        $cities = array_map(fn ($city) => [
            'value' => $city->value,
            'label' => $city->label(),
        ], OntarioCity::cases()
        );

        return inertia('events/organizer/create', [
            'categories' => $categories,
            'cities' => $cities,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {

        Gate::authorize('create', Event::class);

        $validatedData = $request->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'location' => ['required', 'string', 'max:255'],
                'city' => ['required', Rule::enum(OntarioCity::class)],
                'startDate' => ['required', 'date'],
                'endDate' => ['required', 'date', 'after_or_equal:startDate'],
                'category' => ['required', Rule::enum(EventCategory::class)],
                'description' => ['nullable', 'string'],
                'featuredImage' => ['nullable', 'image', 'max:2048'],
                'mapImage' => ['nullable', 'image', 'max:2048'],
                'stands' => ['nullable', 'array'],
                'stands.*.label' => ['required_with:stands', 'string', 'max:100'],
                'stands.*.size' => ['nullable', 'string', 'max:100'],
                'stands.*.description' => ['nullable', 'string'],
            ],
            [],
            [
                'stands.*.label' => 'stand label',
                'stands.*.size' => 'stand size',
                'stands.*.description' => 'stand description',
            ]
        );

        DB::transaction(function () use ($validatedData) {
            $event = Auth::user()->events()->create([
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

        return redirect()->route('events.index');
    }

    public function edit(Event $event): Response
    {
        Gate::authorize('update', $event);

        $categories = array_map(fn ($category) => [
            'value' => $category->value,
            'label' => $category->label()], EventCategory::cases()
        );

        $cities = array_map(fn ($city) => [
            'value' => $city->value,
            'label' => $city->label(),
        ], OntarioCity::cases()
        );

        $eventMapped = [
            'id' => $event->id,
            'name' => $event->name,
            'location' => $event->location,
            'city' => $event->city,
            'start_date' => $event->start_date,
            'end_date' => $event->end_date,
            'description' => $event->description,
            'image_path' => $event->image_path,
            'map_path' => $event->map_path,
            'category' => $event->category,
            'stands' => $event->stands->map(function ($stand) {
                return [
                    'id' => $stand->id,
                    'label' => $stand->label,
                    'size' => $stand->size,
                    'description' => $stand->description,
                ];
            })->toArray(),
        ];

        return inertia('events/organizer/edit', [
            'event' => $eventMapped,
            'cities' => $cities,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        Gate::authorize('update', $event);

        $validatedData = $request->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'location' => ['required', 'string', 'max:255'],
                'startDate' => ['required', 'date'],
                'endDate' => ['required', 'date', 'after_or_equal:startDate'],
                'description' => ['nullable', 'string'],
                'category' => ['required', Rule::enum(EventCategory::class)],
                'featuredImage' => ['nullable', 'image', 'max:2048'],
                'mapImage' => ['nullable', 'image', 'max:2048'],
                'removeFeaturedImage' => ['nullable', 'boolean'],
                'removeMapImage' => ['nullable', 'boolean'],
                'stands' => ['nullable', 'array'],
                'city' => ['required', Rule::enum(OntarioCity::class)],
                'stands.*.id' => ['nullable', 'integer', Rule::exists('stands', 'id')->where('event_id', $event->id)],
                'stands.*.label' => ['required_with:stands', 'string', 'max:100'],
                'stands.*.size' => ['nullable', 'string', 'max:100'],
                'stands.*.description' => ['nullable', 'string'],
            ],
            [],
            [
                'stands.*.label' => 'stand label',
                'stands.*.size' => 'stand size',
                'stands.*.description' => 'stand description',
            ]
        );

        $prevFeaturedImagePath = $event->image_path;
        $prevMapImagePath = $event->map_path;

        DB::transaction(function () use ($event, $request, $validatedData, $prevFeaturedImagePath, $prevMapImagePath) {
            $event->update([
                'name' => $validatedData['name'],
                'location' => $validatedData['location'],
                'start_date' => $validatedData['startDate'],
                'end_date' => $validatedData['endDate'],
                'description' => $validatedData['description'] ?? null,
                'city' => $validatedData['city'],
                'category' => $validatedData['category'],
                'image_path' => $this->resolveImagePath(
                    $request->file('featuredImage'),
                    $request->boolean('removeFeaturedImage'),
                    $prevFeaturedImagePath,
                ),
                'map_path' => $this->resolveImagePath(
                    $request->file('mapImage'),
                    $request->boolean('removeMapImage'),
                    $prevMapImagePath,
                ),
            ]);

            $stands = $validatedData['stands'] ?? [];
            $keptIds = array_filter(array_column($stands, 'id'));

            $event->stands()->whereNotIn('id', $keptIds)->delete();

            foreach ($stands as $stand) {
                $attributes = [
                    'label' => $stand['label'],
                    'size' => $stand['size'] ?? null,
                    'description' => $stand['description'] ?? null,
                ];

                if (! empty($stand['id'])) {
                    $event->stands()->whereKey($stand['id'])->update($attributes);

                    continue;
                }

                $event->stands()->create($attributes);
            }

        });

        $this->deleteReplacedImage($prevFeaturedImagePath, $event->image_path);
        $this->deleteReplacedImage($prevMapImagePath, $event->map_path);

        Inertia::flash('success', 'Event updated successfully.');

        return redirect()->route('events.edit', ['event' => $event->id]);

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

    private function resolveImagePath(?UploadedFile $file, bool $remove, ?string $currentPath): string|null|false
    {
        if ($file) {
            return $file->store('events', 'public');
        }

        return $remove ? null : $currentPath;
    }

    private function deleteReplacedImage(?string $previousPath, ?string $newPath): void
    {
        if ($previousPath && $previousPath !== $newPath) {
            Storage::disk('public')->delete($previousPath);
        }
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
