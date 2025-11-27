<?php

namespace App\Http\Controllers;

use App\Http\Requests\HomeworkRequest;
use App\Models\Course;
use App\Models\Grade;
use App\Models\Homework;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class HomeworkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $homeworks = Homework::with('course.grade', 'course.subject', 'user')
            ->when($request->search_item, function ($q, $v) {
                $q->whereHas('course.grade', function ($q2) use ($v) {
                    $q2->where('name', 'LIKE', "%{$v}%");
                });
            })->when(Auth::user()->role_id == 4, function($q) {
                $q->whereHas('course', function ($q2) {
                    $q2->where('grade_id', Auth::user()->grade_id);
                })->where('room', Auth::user()->room);
            })
            ->get();

        $homeworksByGrade = $homeworks->groupBy(fn($homework) => $homework->course->grade->name);
        $grades = Grade::get();

        return Inertia::render('Homework/Homework', [
            'exists' => Homework::exists(),
            'homeworksByGrade' => $homeworksByGrade,
            'users' => User::where('role_id', 2)->get(),
            'grades' => $grades,
            'courses' => Course::with('subject')->get(),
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
    public function store(HomeworkRequest $request)
    {
        $validatedData = $request->validated();
        Homework::create($validatedData);
        return to_route('homework.index', [
            'search_item' => $request->search_item,
        ])->with('message', 'Created Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Homework $homework)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Homework $homework)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(HomeworkRequest $request, Homework $homework)
    {
        $validatedData = $request->validated();
        $homework->update($validatedData);
        return to_route('homework.index', [
            'search_item' => $request->search_item,
        ])->with('message', 'Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($homework, Request $request)
    {
        switch ($homework) {
            case 'all':
                Homework::query()->delete();
                break;

            default:
                $search_id = $homework == 'param' ? $request->selected_ids : [$homework];
                Homework::whereIn('id', $search_id)->delete();
                break;
        }
        return to_route('homework.index', [
            'search_item' => $request->search_item,
        ])->with('message', 'Deleted Successfully!');
    }
}
