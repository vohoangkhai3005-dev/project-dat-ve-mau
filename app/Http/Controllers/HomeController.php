<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredEvents = Event::featured()->upcoming()->take(6)->get();
        $upcomingEvents = Event::upcoming()->take(8)->get();
        $categories = Event::select('category')
            ->distinct()
            ->pluck('category');

        return view('home', compact('featuredEvents', 'upcomingEvents', 'categories'));
    }

    public function search(Request $request)
    {
        $request->validate([
            'q' => 'nullable|string|max:120',
            'category' => 'nullable|string',
            'city' => 'nullable|string',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date|after_or_equal:date_from',
        ]);

        $query = Event::query()->upcoming();

        if ($q = $request->input('q')) {
            $query->where(function ($qb) use ($q) {
                $qb->where('title', 'like', "%{$q}%")
                   ->orWhere('description', 'like', "%{$q}%")
                   ->orWhere('venue', 'like', "%{$q}%");
            });
        }

        $query->when($request->category, fn($q, $c) => $q->where('category', $c))
              ->when($request->city, fn($q, $c) => $q->where('city', $c))
              ->when($request->date_from, fn($q, $d) => $q->where('start_date', '>=', $d))
              ->when($request->date_to, fn($q, $d) => $q->where('start_date', '<=', $d));

        $events = $query->paginate(12)->withQueryString();

        return view('events.search', compact('events'));
    }
}
