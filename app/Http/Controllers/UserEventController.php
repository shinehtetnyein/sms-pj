<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserEventController extends Controller
{
    public function index(){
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
}
