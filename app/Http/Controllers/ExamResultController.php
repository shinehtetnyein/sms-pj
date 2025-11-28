<?php

namespace App\Http\Controllers;

use App\Http\Requests\ExamResultRequest;
use App\Models\Course;
use App\Models\ExamResult;
use App\Models\Grade;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Dompdf\Dompdf;

class ExamResultController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $exam_results = ExamResult::with('grade', 'user', 'subjects', 'subjects.course.subject')->when($request->search_item, function ($q, $v) {
                            $q->whereHas('user', function ($q2) use ($v) {
                                $q2->where('name', 'LIKE', "%{$v}%");
                            });
                        })->when(Auth::user()->role_id == 4, function($q) {
                            $q->where('user_id', Auth::user()->id);
                        })->paginate(10)->withQueryString();

        $exists = ExamResult::when(Auth::user()->role_id == 4, function($q) {
                            $q->where('user_id', Auth::user()->id);
                        })->exists();

        $grades = Grade::get();
        $students = User::where('role_id', 4)->get();

        return Inertia::render('ExamResult/ExamResult', [
            'exam_results' => $exam_results,
            'grades' => $grades,
            'students' => $students,
            'courses' => Course::with('subject', 'grade')->get(),
            'exists' => $exists,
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
    public function store(ExamResultRequest $request)
    {
        $validated = $request->validated();

        $examResult = ExamResult::create([
            'grade_id' => $validated['grade_id'],
            'user_id' => $validated['user_id'],
            'exam_month' => $validated['exam_month'],
            'exam_year' => $validated['exam_year'],
            'total_marks' => $validated['total_marks'],
            'remark' => $validated['remark'] ?? null,
        ]);

        foreach ($validated['subject_marks'] as $subject) {
            $examResult->subjects()->create([
                'course_id' => $subject['course_id'],
                'mark' => $subject['mark']
            ]);
        }

        return to_route('exam_result.index', [
            'search_item' => $request->search_item,
            'page' => $request->page,
        ])->with('message', 'Created Successfully!');
    }


    /**
     * Display the specified resource.
     */
    public function show(ExamResult $exam_result)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ExamResult $exam_result)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ExamResultRequest $request, ExamResult $exam_result)
    {
        $validated = $request->validated();

        $exam_result->update([
            'grade_id' => $validated['grade_id'],
            'user_id' => $validated['user_id'],
            'exam_month' => $validated['exam_month'],
            'exam_year' => $validated['exam_year'],
            'total_marks' => $validated['total_marks'],
            'remark' => $validated['remark'] ?? null,
        ]);

        foreach ($validated['subject_marks'] as $subject) {
            $exam_result->subjects()->updateOrCreate(['course_id' => $subject['course_id']], ['mark' => $subject['mark']]);
        }

        return to_route('exam_result.index', [
            'search_item' => $request->search_item,
            'page' => $request->page,
        ])->with('message', 'Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($exam_result, Request $request)
    {
        switch ($exam_result) {
            case 'all':
                ExamResult::query()->delete();
                break;

            default:
                $search_id = $exam_result == 'param' ? $request->selected_ids : [$exam_result];
                ExamResult::whereIn('id', $search_id)->delete();
                break;
        }
        return to_route('exam_result.index', [
            'search_item' => $request->search_item,
            'page' => $request->page,
        ])->with('message', 'Deleted Successfully!');
    }

    public function download(ExamResult $exam_result)
    {
        $dompdf = new Dompdf();

        $html = view('pdf.exam_result', [
            'exam_result' => $exam_result
        ])->render(); //to get plain html from blade view

        $dompdf->loadHtml($html);

        $dompdf->setPaper('A4', 'portrait');

        $dompdf->render();

        return $dompdf->stream('Exam_Result_' . $exam_result->user->name . '.pdf');
    }
}
