<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::latest()->paginate(12);

        return view('events.index', compact('events'));
    }

    public function show($id)
    {
        $event = Event::findOrFail($id);

        return view('events.show', compact('event'));
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'event_date' => 'required|date',
        ]);

        $event = Event::create(array_merge($data, ['created_by' => auth()->id()]));

        return redirect('/events/'.$event->id);
    }

    public function edit(Event $event)
    {
        if ($event->created_by !== auth()->id()) {
            abort(403);
        }

        return view('events.create', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        if ($event->created_by !== auth()->id()) {
            abort(403);
        }

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'event_date' => 'required|date',
        ]);

        $event->update($data);

        return redirect()->route('dashboard')->with('success', 'Event updated.');
    }

    public function destroy(Event $event)
    {
        if ($event->created_by !== auth()->id()) {
            abort(403);
        }

        $event->delete();

        return redirect()->route('dashboard')->with('success', 'Event deleted.');
    }
}