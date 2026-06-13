<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show the landing page with featured events.
     */
    public function index()
    {
        $events = Event::orderBy('event_date', 'asc')
            ->where('event_date', '>=', now())
            ->take(6)
            ->get();

        return view('home', compact('events'));
    }
}
