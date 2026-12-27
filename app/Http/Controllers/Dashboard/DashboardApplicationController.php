<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Stand;
use App\Models\User;
use App\OntarioCity;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class DashboardApplicationController extends Controller
{
    private const PER_PAGE = 10;

    private const STATUSES = ['pending', 'approved', 'rejected'];

    public function index(Request $request): Response
    {
        /** @var User $user */
        $user = $request->user();

        $status = $request->query('status');
        $status = in_array($status, self::STATUSES, true) ? $status : null;

        // A stand the organizer doesn't own is ignored.
        $stand = Stand::query()
            ->whereHas('event', fn ($query) => $query->where('user_id', $user->id))
            ->with('event')
            ->find($request->integer('stand'));

        $applications = Application::query()
            ->whereHas('stand.event', fn ($query) => $query->where('user_id', $user->id))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->when($stand, fn ($query) => $query->where('stand_id', $stand?->getKey()))
            ->with(['user', 'stand.event'])
            ->orderByRaw("status = 'pending' desc")
            ->latest()
            ->orderByDesc('id')
            ->paginate(self::PER_PAGE)
            ->withQueryString()
            ->through(fn (Application $application) => $this->row($application));

        return inertia('dashboard/applications/index', [
            'applications' => $applications,
            'status' => $status,
            'stand' => $stand ? [
                'id' => (int) $stand->getKey(),
                'label' => (string) $stand->getAttribute('label'),
                'event_name' => (string) $stand->event?->getAttribute('name'),
            ] : null,
        ]);
    }

    public function show(Application $application): Response
    {
        Gate::authorize('view', $application);

        $application->load(['user', 'stand.event']);

        $stand = $application->stand;
        $event = $stand->event;
        $city = (string) $event->getAttribute('city');

        $startDate = date('M j, Y', (int) strtotime((string) $event->getAttribute('start_date')));
        $endDate = date('M j, Y', (int) strtotime((string) $event->getAttribute('end_date')));

        return inertia('dashboard/applications/show', [
            'application' => [
                'id' => (int) $application->getKey(),
                'status' => (string) $application->getAttribute('status'),
                'message' => (string) $application->getAttribute('message'),
                'submitted_at' => $application->created_at?->format('M j, Y'),
                'vendor' => [
                    'business_name' => $application->user->getAttribute('business_name'),
                    'email' => $application->user->email,
                ],
                'stand' => [
                    'label' => (string) $stand->getAttribute('label'),
                    'size' => $stand->getAttribute('size'),
                    'description' => $stand->getAttribute('description'),
                ],
                'event' => [
                    'id' => (int) $event->getKey(),
                    'name' => (string) $event->getAttribute('name'),
                    'dates' => $startDate === $endDate ? $startDate : "$startDate - $endDate",
                    'location' => $event->getAttribute('location'),
                    'city' => OntarioCity::tryFrom($city)?->label() ?? $city,
                ],
                'other_pending_count' => $this->otherApplications($application)->where('status', 'pending')->count(),
                'is_stand_taken' => $this->otherApplications($application)->where('status', 'approved')->exists(),
            ],
        ]);
    }

    public function updateStatus(Request $request, Application $application): RedirectResponse
    {
        Gate::authorize('updateStatus', $application);

        $validated = $request->validate([
            'status' => 'required|string|in:approved,rejected',
        ]);

        DB::transaction(function () use ($application, $validated) {
            // Decisions for the same stand wait for each other, so only one vendor can be approved.
            Stand::query()->whereKey($application->stand_id)->lockForUpdate()->first();

            if ($application->refresh()->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'This application has already been decided.',
                ]);
            }

            if ($validated['status'] === 'approved') {
                if ($this->otherApplications($application)->where('status', 'approved')->exists()) {
                    throw ValidationException::withMessages([
                        'status' => 'This stand already has an approved vendor.',
                    ]);
                }

                $this->otherApplications($application)
                    ->where('status', 'pending')
                    ->update(['status' => 'rejected']);
            }

            $application->update($validated);
        });

        Inertia::flash('success', "Application {$validated['status']} successfully.");

        return back();
    }

    /**
     * The other applications for the same stand.
     *
     * @return Builder<Application>
     */
    private function otherApplications(Application $application): Builder
    {
        return Application::query()
            ->where('stand_id', $application->stand_id)
            ->whereKeyNot($application->getKey());
    }

    /**
     * Only what the table shows is sent to the frontend.
     *
     * @return array{id: int, vendor_name: string, event_name: string, stand_label: string, status: string, submitted_at: string|null}
     */
    private function row(Application $application): array
    {
        return [
            'id' => (int) $application->getKey(),
            'vendor_name' => (string) ($application->user->getAttribute('business_name') ?: $application->user->email),
            'event_name' => (string) $application->stand->event->getAttribute('name'),
            'stand_label' => (string) $application->stand->getAttribute('label'),
            'status' => (string) $application->getAttribute('status'),
            'submitted_at' => $application->created_at?->format('M j, Y'),
        ];
    }
}
