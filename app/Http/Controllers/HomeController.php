<?php

namespace App\Http\Controllers;

use App\Models\Event;

class HomeController extends Controller
{
    public function index()
    {
        $upcomingEvents = Event::orderBy('event_date')
            ->take(10)
            ->get();

        return view('pages.home', compact('upcomingEvents'));
    }
}