<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Event;
use App\Models\Stand;
use App\Models\User;
use App\OntarioCity;
use Illuminate\Http\Request;
use Inertia\Response;

class DashboardController extends Controller
{
    private const EVENTS_LIMIT = 5;

    private const WAITING_LIMIT = 5;

    /**
     * Both lists cover the organizer's upcoming events only.
     */
    public function index(Request $request): Response
    {
        /** @var User $user */
        $user = $request->user();

        $events = $user->events()
            ->whereDate('end_date', '>=', today())
            ->with(['stands' => fn ($query) => $query->withCount([
                'applications as pending_count' => fn ($query) => $query->where('status', 'pending'),
                'applications as approved_count' => fn ($query) => $query->where('status', 'approved'),
            ])])
            ->orderBy('start_date')
            ->orderBy('id')
            ->limit(self::EVENTS_LIMIT)
            ->get();

        $waiting = Application::query()
            ->where('status', 'pending')
            ->whereHas('stand.event', fn ($query) => $query
                ->where('user_id', $user->id)
                ->whereDate('end_date', '>=', today()));

        return inertia('dashboard/index', [
            'events' => $events->map(fn (Event $event) => $this->eventRow($event)),
            'waitingCount' => (clone $waiting)->count(),
            'waiting' => $waiting
                ->with(['user', 'stand.event'])
                ->oldest()
                ->orderBy('id')
                ->limit(self::WAITING_LIMIT)
                ->get()
                ->map(fn (Application $application) => $this->waitingRow($application)),
            'hasPastEvents' => $user->events()->whereDate('end_date', '<', today())->exists(),
        ]);
    }

    /**
     * @return array{id: int, name: string, dates: string, city: string, taken: int, pending: int, open: int}
     */
    private function eventRow(Event $event): array
    {
        $startDate = date('M j, Y', (int) strtotime((string) $event->getAttribute('start_date')));
        $endDate = date('M j, Y', (int) strtotime((string) $event->getAttribute('end_date')));
        $city = (string) $event->getAttribute('city');

        // Each stand counts once: taken, else waiting for a decision, else open.
        $states = $event->stands->countBy(fn (Stand $stand) => match (true) {
            (int) $stand->getAttribute('approved_count') > 0 => 'taken',
            (int) $stand->getAttribute('pending_count') > 0 => 'pending',
            default => 'open',
        });

        return [
            'id' => (int) $event->getKey(),
            'name' => (string) $event->getAttribute('name'),
            'dates' => $startDate === $endDate ? $startDate : "$startDate - $endDate",
            'city' => OntarioCity::tryFrom($city)?->label() ?? $city,
            'taken' => (int) $states->get('taken', 0),
            'pending' => (int) $states->get('pending', 0),
            'open' => (int) $states->get('open', 0),
        ];
    }

    /**
     * @return array{id: int, vendor_name: string, stand_label: string, event_name: string, submitted_at: string|null}
     */
    private function waitingRow(Application $application): array
    {
        return [
            'id' => (int) $application->getKey(),
            'vendor_name' => (string) ($application->user->getAttribute('business_name') ?: $application->user->email),
            'stand_label' => (string) $application->stand->getAttribute('label'),
            'event_name' => (string) $application->stand->event->getAttribute('name'),
            'submitted_at' => $application->created_at?->format('M j, Y'),
        ];
    }
}
