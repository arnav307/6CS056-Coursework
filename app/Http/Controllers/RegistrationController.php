<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    /**
     * Register the authenticated student for the specified event.
     */
    public function store(Request $request, Event $event): RedirectResponse
    {
        $user = $request->user();

        abort_unless($user->isStudent(), 403, 'Only students can register for events.');

        $outcome = DB::transaction(function () use ($event, $user): string {
            $lockedEvent = Event::whereKey($event->id)->lockForUpdate()->firstOrFail();

            if ($lockedEvent->registrations()->where('user_id', $user->id)->exists()) {
                return 'duplicate';
            }

            $registeredCount = $lockedEvent->registrations()
                ->where('status', 'registered')
                ->count();

            if ($registeredCount >= $lockedEvent->capacity) {
                return 'full';
            }

            Registration::create([
                'user_id' => $user->id,
                'event_id' => $lockedEvent->id,
                'status' => 'registered',
            ]);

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
}
