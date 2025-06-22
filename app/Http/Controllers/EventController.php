<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $today = Carbon::today()->toDateString();

        $ongoing = Event::whereDate('from_date', '<=', $today)
                        ->whereDate('to_date', '>=', $today)
                        ->orderBy('from_date', 'asc')
                        ->paginate(6);

        $upcoming = Event::whereDate('from_date', '>', $today)
                        ->orderBy('from_date', 'asc')
                        ->paginate(6);

        $past = Event::whereDate('to_date', '<', $today)
                    ->orderBy('from_date', 'desc')
                    ->paginate(6);

        return Inertia::render('News', [
            'ongoing' => $ongoing,
            'upcoming' => $upcoming,
            'past' => $past
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Event $event)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Event $event)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Event $event)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        //
    }
}
