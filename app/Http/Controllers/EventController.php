<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Inertia\Response;

class EventController extends Controller
{
    public function index(): Response
    {
        $user = Auth::user();

        $events = array_map(function ($event) {
            return [
                'id' => $event['id'],
                'name' => $event['name'],
                'location' => $event['location'],
                'start_date' => $event['start_date'],
                'end_date' => $event['end_date'],
                'description' => $event['description'],
                'image_path' => $event['image_path'],
            ];
        }, $user->events()->get()->toArray());

        return inertia('events/index', [
            'events' => $events,
        ]);
    }

    public function create(): Response
    {
        Gate::authorize('create', Event::class);

        return inertia('events/create');
    }

    public function store(Request $request): RedirectResponse
    {

        Gate::authorize('create', Event::class);

        $validatedData = $request->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'location' => ['required', 'string', 'max:255'],
                'startDate' => ['required', 'date'],
                'endDate' => ['required', 'date', 'after_or_equal:startDate'],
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
                'start_date' => $validatedData['startDate'],
                'end_date' => $validatedData['endDate'],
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

        return redirect()->route('events.index')->with('success', 'Event created successfully.');
    }

    public function edit(Event $event): Response
    {
        Gate::authorize('create', Event::class);

        $eventMapped = [
            'id' => $event->id,
            'name' => $event->name,
            'location' => $event->location,
            'start_date' => $event->start_date,
            'end_date' => $event->end_date,
            'description' => $event->description,
            'image_path' => $event->image_path,
            'map_path' => $event->map_path,
            'stands' => $event->stands->map(function ($stand) {
                return [
                    'id' => $stand->id,
                    'label' => $stand->label,
                    'size' => $stand->size,
                    'description' => $stand->description,
                ];
            })->toArray(),
        ];

        return inertia('events/edit', [
            'event' => $eventMapped,
            'success' => session('success'),
        ]);
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        Gate::authorize('create', Event::class);

        $validatedData = $request->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'location' => ['required', 'string', 'max:255'],
                'startDate' => ['required', 'date'],
                'endDate' => ['required', 'date', 'after_or_equal:startDate'],
                'description' => ['nullable', 'string'],
                'featuredImage' => ['nullable', 'image', 'max:2048'],
                'mapImage' => ['nullable', 'image', 'max:2048'],
                'removeFeaturedImage' => ['nullable', 'boolean'],
                'removeMapImage' => ['nullable', 'boolean'],
                'stands' => ['nullable', 'array'],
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

            $this->syncStands($event, $validatedData['stands'] ?? []);
        });

        $this->deleteReplacedImage($prevFeaturedImagePath, $event->image_path);
        $this->deleteReplacedImage($prevMapImagePath, $event->map_path);

        return redirect()->route('events.edit', ['event' => $event->id])->with('success', 'Event updated successfully.');

    }

    /**
     * Removed stands are deleted, ones with an id are updated, the rest are created.
     *
     * @param  array<int, array{id?: int|null, label: string, size?: string|null, description?: string|null}>  $stands
     */
    private function syncStands(Event $event, array $stands): void
    {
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
    }

    /** A new upload wins, then an explicit removal, otherwise the current path is kept. */
    private function resolveImagePath(?UploadedFile $file, bool $remove, ?string $currentPath): ?string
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
}
