<?php

namespace App\Http\Controllers;

use App\Http\Requests\CourseRequest;
use App\Models\Course;
use App\Models\Grade;
use App\Models\Subject;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $grades = Grade::with('subjects')->whereHas('subjects')
            ->when($request->search_item, function ($q, $v) {
                $q->where('name', 'LIKE', "%{$v}%");
            })
            ->orderBy('id')
            ->get();

        return Inertia::render('Course/Course', [
            'grades' => $grades,
            'exists' => Grade::with('subjects')->whereHas('subjects')->exists(),
            'all_grades' => Grade::get(),
            'subjects' => Subject::get(),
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
    public function store(CourseRequest $request)
    {
        $validatedData = $request->validated();
        foreach ($validatedData['subjects'] as $subjectId) {
            Course::create([
                'grade_id' => $validatedData['grade_id'],
                'subject_id' => $subjectId
            ]);
        }
        return to_route('course.index', [
            'search_item' => $request->search_item,
        ])->with('message', 'Created Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CourseRequest $request, Grade $course)
    {
        $validated = $request->validated();

        $subjectIds = $validated['subjects'] ?? [];

        $course->subjects()->sync($subjectIds);

        return to_route('course.index', [
            'search_item' => $request->search_item,
        ])->with('message', 'Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($course, Request $request)
    {
        switch ($course) {
            case 'all':
                Course::query()->delete();
                break;

            default:
                $search_id = $course == 'param' ? $request->selected_ids : [$course];
                Course::whereIn('grade_id', $search_id)->delete();
                break;
        }
        return to_route('course.index', [
            'search_item' => $request->search_item,
        ])->with('message', 'Deleted Successfully!');
    }
}
