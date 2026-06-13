<?php

namespace App\Http\Controllers;

use App\Mail\EventRegistrationMail;
use App\Models\Event;
use App\Models\EventRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class EventController extends Controller
{
    /**
     * Display a listing of all events.
     */
    public function index()
    {
        $events = Event::orderBy('event_date', 'asc')->paginate(9);

        return view('events.index', compact('events'));
    }

    /**
     * Display the specified event detail.
     */
    public function show($id)
    {
        $event = Event::findOrFail($id);

        // Check if user is already registered
        $isRegistered = EventRegistration::where('user_id', Auth::id())
            ->where('event_id', $id)
            ->exists();

        return view('events.show', compact('event', 'isRegistered'));
    }

    /**
     * Register the authenticated user to an event.
     */
    public function register($id)
    {
        $event = Event::findOrFail($id);
        $user = Auth::user();

        // Check if already registered
        $existing = EventRegistration::where('user_id', $user->id)
            ->where('event_id', $id)
            ->first();

        if ($existing) {
            return redirect()->route('events.show', $id)
                ->with('warning', 'Anda sudah terdaftar di event ini.');
        }

        // Create registration
        EventRegistration::create([
            'user_id' => $user->id,
            'event_id' => $event->id,
            'status' => 'registered',
            'registered_at' => now(),
        ]);

        // Send confirmation email
        Mail::to($user->email)->send(new EventRegistrationMail($user, $event));

        return redirect()->route('events.show', $id)
            ->with('success', 'Berhasil mendaftar event! Email konfirmasi telah dikirim.');
    }
}
