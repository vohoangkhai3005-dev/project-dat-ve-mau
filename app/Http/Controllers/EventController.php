<?php

namespace App\Http\Controllers;

use App\Models\Event;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::upcoming()->paginate(12);
        return view('events.index', compact('events'));
    }

    public function byCategory(string $category)
    {
        $events = Event::byCategory($category)->upcoming()->paginate(12);
        return view('events.index', compact('events', 'category'));
    }

    public function show(Event $event)
    {
        $event->load(['tickets']);
        $relatedEvents = Event::byCategory($event->category)
            ->where('id', '!=', $event->id)
            ->upcoming()
            ->take(4)
            ->get();

        return view('events.show', compact('event', 'relatedEvents'));
    }

    public function selectSeats(Event $event)
    {
        $event->load(['tickets', 'seats']);
        return view('events.seats', compact('event'));
    }
}
