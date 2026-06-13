<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Show the user dashboard with event statistics.
     * Uses Query Builder (DB::table) instead of Eloquent as per requirements.
     */
    public function index()
    {
        $userId = Auth::id();

        // Count total events joined using Query Builder
        $totalEvents = DB::table('event_registrations')
            ->where('user_id', $userId)
            ->count();

        // Get list of events joined with event details using Query Builder
        $myEvents = DB::table('event_registrations')
            ->join('events', 'event_registrations.event_id', '=', 'events.id')
            ->where('event_registrations.user_id', $userId)
            ->select(
                'events.id',
                'events.title',
                'events.description',
                'events.event_date',
                'event_registrations.status',
                'event_registrations.registered_at'
            )
            ->orderBy('event_registrations.registered_at', 'desc')
            ->get();

        // Count upcoming events using Query Builder
        $upcomingEvents = DB::table('event_registrations')
            ->join('events', 'event_registrations.event_id', '=', 'events.id')
            ->where('event_registrations.user_id', $userId)
            ->where('events.event_date', '>=', now())
            ->count();

        // Count past events using Query Builder
        $pastEvents = DB::table('event_registrations')
            ->join('events', 'event_registrations.event_id', '=', 'events.id')
            ->where('event_registrations.user_id', $userId)
            ->where('events.event_date', '<', now())
            ->count();

        return view('dashboard', compact('totalEvents', 'myEvents', 'upcomingEvents', 'pastEvents'));
    }
}
