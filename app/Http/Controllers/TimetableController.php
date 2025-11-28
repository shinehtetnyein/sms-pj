<?php

namespace App\Http\Controllers;

use App\Http\Requests\TimetableRequest;
use App\Models\Course;
use App\Models\Grade;
use App\Models\Timetable;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TimetableController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $timetables = Timetable::with('slots', 'grade')->when($request->search_item, function ($q, $v) {
                            $q->whereHas('grade', function ($q2) use ($v) {
                                $q2->where('name', 'LIKE', "%{$v}%");
                            });
                        })->paginate(10)->withQueryString();

        $exists = Timetable::exists();

        $grades = Grade::get();
        $teachers = User::where('role_id', 2)->get();

        return Inertia::render('Timetable/Timetable', [
            'timetables' => $timetables,
            'grades' => $grades,
            'courses' => Course::with('subject', 'grade')->get(),
            'exists' => $exists,
            'teachers' => $teachers,
            'search_item' => $request->search_item,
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
    public function store(TimetableRequest $request)
    {
        $validated = $request->validated();

        $timetable = Timetable::create([
            'grade_id' => $validated['grade_id'],
            'room' => $validated['room'],
        ]);

        foreach ($validated['slots'] as $slot) {
            $timetable->slots()->create([
                'weekday'    => $slot['weekday'],
                'start_time' => $slot['start_time'],
                'end_time'   => $slot['end_time'],
                'course_id'  => $slot['course_id'],
                'user_id' => $slot['user_id'],
            ]);
        }

        return to_route('timetable.index', [
            'search_item' => $request->search_item,
            'page' => $request->page,
        ])->with('message', 'Created Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Timetable $timetable)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Timetable $timetable)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TimetableRequest $request, Timetable $timetable)
    {
        $validated = $request->validated();

        $timetable->update([
            'grade_id' => $validated['grade_id'],
            'room' => $validated['room'],
        ]);

        $timetable->slots()->delete();

        foreach ($validated['slots'] as $slot) {
            $timetable->slots()->create([
                'weekday' => $slot['weekday'],
                'start_time' => $slot['start_time'],
                'end_time' => $slot['end_time'],
                'course_id' => $slot['course_id'],
                'user_id' => $slot['user_id'],
            ]);
        }

        return to_route('timetable.index', [
            'search_item' => $request->search_item,
            'page' => $request->page,
        ])->with('message', 'Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($timetable, Request $request)
    {
        switch ($timetable) {
            case 'all':
                Timetable::query()->delete();
                break;

            default:
                $search_id = $timetable == 'param' ? $request->selected_ids : [$timetable];
                Timetable::whereIn('id', $search_id)->delete();
                break;
        }
        return to_route('timetable.index', [
            'search_item' => $request->search_item,
            'page' => $request->page,
        ])->with('message', 'Deleted Successfully!');
    }
}
