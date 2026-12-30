<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    /**
     * Display the authenticated student's event registrations.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        abort_unless($user->isStudent(), 403, 'Only students can view registrations.');

        $registrations = $user->registrations()
            ->with('event')
            ->latest()
            ->get();

        return view('registrations.index', compact('registrations'));
    }

    /**
     * Register the authenticated student for the specified event.
     */
    public function store(Request $request, Event $event): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user->isStudent(), 403, 'Only students can register for events.');

        $outcome = DB::transaction(function () use ($event, $user): string {
            $lockedEvent = Event::whereKey($event->id)->lockForUpdate()->firstOrFail();

            $existingRegistration = $lockedEvent->registrations()
                ->where('user_id', $user->id)
                ->first();

            if ($existingRegistration && $existingRegistration->status === 'registered') {
                return 'duplicate';
            }

            $registeredCount = $lockedEvent->registrations()
                ->where('status', 'registered')
                ->count();

            if ($registeredCount >= $lockedEvent->capacity) {
                return 'full';
            }

            if ($existingRegistration) {
                $existingRegistration->update(['status' => 'registered']);
            } else {
                Registration::create([
                    'user_id' => $user->id,
                    'event_id' => $lockedEvent->id,
                    'status' => 'registered',
                ]);
            }

            return 'registered';
        });

        return match ($outcome) {
            'duplicate' => redirect()
                ->route('events.show', $event)
                ->with('error', 'You are already registered for this event.'),
            'full' => redirect()
                ->route('events.show', $event)
                ->with('error', 'This event has reached its maximum capacity.'),
            default => redirect()
                ->route('events.show', $event)
                ->with('success', 'You have successfully registered for this event.'),
        };
    }

    /**
     * Cancel the authenticated student's own registration.
     */
    public function destroy(Request $request, Registration $registration): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user->isStudent(), 403, 'Only students can cancel registrations.');
        abort_unless($registration->user_id === $user->id, 403, 'You can only cancel your own registrations.');

        if ($registration->status === 'cancelled') {
            return redirect()
                ->route('registrations.index')
                ->with('error', 'This registration has already been cancelled.');
        }

        $registration->update(['status' => 'cancelled']);

        $redirectRoute = $request->input('redirect_to') === 'event'
            ? route('events.show', $registration->event_id)
            : route('registrations.index');

        return redirect($redirectRoute)
            ->with('success', 'Your registration has been cancelled.');
    }
}
