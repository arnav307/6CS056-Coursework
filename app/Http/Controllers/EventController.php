<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\View\View;

class EventController extends Controller
{
    /**
     * Display a listing of events from the database.
     */
    public function index(): View
    {
        $events = Event::orderBy('date')->orderBy('time')->get();

        return view('events.index', compact('events'));
    }

    /**
     * Display the specified event details.
     */
    public function show(Event $event): View
    {
        $registeredCount = $event->registrations()
            ->where('status', 'registered')
            ->count();

        $registration = auth()->check()
            ? $event->registrations()->where('user_id', auth()->id())->first()
            : null;

        $isRegistered = $registration?->status === 'registered';

        return view('events.show', compact('event', 'registeredCount', 'isRegistered', 'registration'));
    }
}
