<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $createdEvents = $user->events()->latest()->get();
        $registrations = $user->registrations()->with(['event', 'attendance.checkedBy'])->get();

        return view('dashboard.index', compact('createdEvents', 'registrations'));
    }
}
