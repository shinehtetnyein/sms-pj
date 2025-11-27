<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExamRequest;
use App\Models\Course;
use App\Models\Exam;
use App\Models\Grade;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ExamController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $exams = Exam::with('course.grade', 'course.subject')
            ->when($request->search_item, function ($q, $v) {
                $q->whereHas('course.grade', function ($q2) use ($v) {
                    $q2->where('name', 'LIKE', "%{$v}%");
                });
            })
            ->get();

        $examsByGrade = $exams->groupBy(fn($exam) => $exam->course->grade->name);
        $grades = Grade::get();

        return Inertia::render('Exam/Exam', [
            'exists' => Exam::exists(),
            'examsByGrade' => $examsByGrade,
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
    public function store(ExamRequest $request)
    {
        $validatedData = $request->validated();
        Exam::create($validatedData);
        return to_route('exam.index', [
            'search_item' => $request->search_item,
        ])->with('message', 'Created Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Exam $exam)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Exam $exam)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ExamRequest $request, Exam $exam)
    {
        $validatedData = $request->validated();
        $exam->update($validatedData);
        return to_route('exam.index', [
            'search_item' => $request->search_item,
        ])->with('message', 'Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($exam, Request $request)
    {
        switch ($exam) {
            case 'all':
                Exam::query()->delete();
                break;

            default:
                $search_id = $exam == 'param' ? $request->selected_ids : [$exam];
                Exam::whereIn('id', $search_id)->delete();
                break;
        }
        return to_route('exam.index', [
            'search_item' => $request->search_item,
        ])->with('message', 'Deleted Successfully!');
    }
}
