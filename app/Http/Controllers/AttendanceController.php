<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function scan($token)
    {
        $registration = Registration::where('qr_token', $token)->with('event', 'attendance')->firstOrFail();

        $user = auth()->user();

        // allow the registering user to view their own ticket OR volunteers for the event
        $isVolunteer = $registration->event->volunteers()->where('user_id', $user->id)->exists();

        if (! $isVolunteer && $registration->user_id !== $user->id) {
            return redirect()->back()->withErrors('Not authorized to scan this ticket.');
        }

        if ($registration->attendance) {
            return redirect()->back()->with('message', 'This ticket has already been checked in.');
        }

        Attendance::create([
            'registration_id' => $registration->id,
            'checked_by' => $user->id,
            'checked_in_at' => now(),
        ]);

        return redirect()->route('events.show', $registration->event->id)->with('success', 'Attendance recorded.');
    }

    public function index(Event $event)
    {
        if ($event->created_by !== auth()->id()) {
            abort(403);
        }

        $attendances = Attendance::whereIn('registration_id', $event->registrations()->pluck('id'))
            ->with(['registration.user', 'checkedBy'])
            ->get();

        return view('events.attendance', compact('event', 'attendances'));
    }
}
