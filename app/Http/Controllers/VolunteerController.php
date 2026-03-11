<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class VolunteerController extends Controller
{
    public function assign(Request $request, Event $event)
    {
        $user = auth()->user();

        if ($event->volunteers()->where('user_id', $user->id)->exists()) {
            return back()->with('message', 'You are already a volunteer for this event.');
        }

        $event->volunteers()->create(['user_id' => $user->id]);

        return back()->with('success', 'You are now a volunteer for this event.');
    }

    public function index(Event $event)
    {
        if ($event->created_by !== auth()->id()) {
            abort(403);
        }

        $volunteers = $event->volunteers()->with('user')->get();

        return view('events.volunteers', compact('event', 'volunteers'));
    }

    public function remove(Event $event, $userId)
    {
        if ($event->created_by !== auth()->id()) {
            abort(403);
        }

        $event->volunteers()->where('user_id', $userId)->delete();

        return back()->with('success', 'Volunteer removed.');
    }
}
