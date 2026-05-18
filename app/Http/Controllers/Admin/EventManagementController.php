<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventManagementController extends Controller
{
    public function index()
    {
        $events = Event::latest()->paginate(15);
        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('admin.events.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'required|string',
            'category' => 'required|string',
            'venue' => 'required|string',
            'city' => 'required|string',
            'address' => 'required|string',
            'start_date' => 'required|date|after:now',
            'end_date' => 'required|date|after:start_date',
            'organizer' => 'required|string',
            'min_price' => 'required|numeric|min:0',
            'max_price' => 'required|numeric|gte:min_price',
            'total_seats' => 'required|integer|min:1',
            'image' => 'nullable|image|max:4096',
            'is_featured' => 'boolean',
        ]);

        $data['available_seats'] = $data['total_seats'];
        $data['status'] = 'active';

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('events', 'public');
        }

        Event::create($data);

        return redirect()->route('admin.events.index')
            ->with('success', 'Tạo sự kiện thành công.');
    }

    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $data = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'required|string',
            'category' => 'required|string',
            'venue' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'min_price' => 'required|numeric|min:0',
            'max_price' => 'required|numeric|gte:min_price',
            'status' => 'required|in:active,paused,cancelled',
            'is_featured' => 'boolean',
        ]);

        $event->update($data);
        return redirect()->route('admin.events.index')
            ->with('success', 'Cập nhật sự kiện thành công.');
    }

    public function destroy(Event $event)
    {
        $event->delete();
        return back()->with('success', 'Đã xóa sự kiện.');
    }

    public function show(Event $event)
    {
        return view('admin.events.show', compact('event'));
    }
}
