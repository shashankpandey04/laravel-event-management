<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RegistrationController extends Controller
{
    public function store(Event $event)
    {
        $user = auth()->user();

        $exists = $event->registrations()->where('user_id', $user->id)->exists();

        if ($exists) {
            return redirect()->back()->with('message', 'You are already registered for this event.');
        }

        $registration = $event->registrations()->create([
            'user_id' => $user->id,
            'qr_token' => (string) Str::uuid(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Registration successful.');
    }
}
