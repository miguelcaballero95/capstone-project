<?php

namespace App\Http\Controllers\Dashboard;

use App\EventCategory;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Application;
use App\Models\Event;
use App\Models\Stand;
use App\Models\User;
use App\OntarioCity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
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

    public function show(Event $event): Response
    {
        Gate::authorize('view', $event);

        $stands = $event->stands()
            ->withCount([
                'applications as pending_count' => fn ($query) => $query->where('status', 'pending'),
                'applications as approved_count' => fn ($query) => $query->where('status', 'approved'),
            ])
            ->orderBy('id')
            ->get()
            ->map(fn (Stand $stand) => [
                'id' => (int) $stand->getKey(),
                'label' => (string) $stand->getAttribute('label'),
                'size' => $stand->getAttribute('size'),
                'description' => $stand->getAttribute('description'),
                'is_taken' => (int) $stand->getAttribute('approved_count') > 0,
                'pending_count' => (int) $stand->getAttribute('pending_count'),
            ])
            // Stands waiting for a decision come first, then other open stands, then taken ones.
            ->sortBy(fn (array $stand) => $stand['is_taken'] ? 2 : ($stand['pending_count'] > 0 ? 0 : 1))
            ->values();

        $imagePath = $event->getAttribute('image_path');
        $mapPath = $event->getAttribute('map_path');

        return inertia('dashboard/events/show', [
            'event' => [
                ...$this->row($event->loadCount('stands')),
                'description' => $event->getAttribute('description'),
                'location' => $event->getAttribute('location'),
                'image_path' => $imagePath ? "/storage/$imagePath" : null,
                'map_path' => $mapPath ? "/storage/$mapPath" : null,
                'is_past' => Carbon::parse((string) $event->getAttribute('end_date'))->lt(today()),
                'stands' => $stands,
            ],
        ]);
    }

    public function edit(Event $event): Response
    {
        Gate::authorize('update', $event);

        return inertia('dashboard/events/edit', [
            'event' => [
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
            ],
            'categories' => EventCategory::getArray(),
            'cities' => OntarioCity::getArray(),
        ]);
    }

    public function update(UpdateEventRequest $request, Event $event): RedirectResponse
    {
        Gate::authorize('update', $event);

        $validatedData = $request->validated();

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

        return redirect()->route('dashboard.events.edit', ['event' => $event->id]);
    }

    public function delete(Event $event): Response
    {
        Gate::authorize('update', $event);

        $applications = Application::query()
            ->whereHas('stand', fn ($query) => $query->where('event_id', $event->getKey()))
            ->with(['user', 'stand'])
            ->orderBy('stand_id')
            ->get();

        return inertia('dashboard/events/delete', [
            'event' => [
                'id' => (int) $event->getKey(),
                'name' => (string) $event->getAttribute('name'),
                'is_past' => Carbon::parse((string) $event->getAttribute('end_date'))->lt(today()),
                'has_images' => $event->getAttribute('image_path') || $event->getAttribute('map_path'),
                'stands_count' => $event->stands()->count(),
                'applications_count' => $applications->count(),
                'approved' => $applications
                    ->where('status', 'approved')
                    ->map(fn (Application $application) => [
                        'id' => (int) $application->getKey(),
                        'vendor_id' => (int) $application->getAttribute('user_id'),
                        'business_name' => $application->user?->getAttribute('business_name'),
                        'email' => (string) $application->user?->getAttribute('email'),
                        'stand_label' => (string) $application->stand?->getAttribute('label'),
                    ])
                    ->values(),
            ],
        ]);
    }

    public function destroy(Event $event): RedirectResponse
    {
        Gate::authorize('update', $event);

        $event->delete();

        $this->deleteReplacedImage($event->image_path, null);
        $this->deleteReplacedImage($event->map_path, null);

        Inertia::flash('success', 'Event deleted successfully.');

        return redirect()->route('dashboard.events.index');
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
