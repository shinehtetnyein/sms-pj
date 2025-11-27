<?php

namespace App\Http\Controllers;

use App\Http\Requests\TeacherGradeSubjectRequest;
use App\Models\Course;
use App\Models\Grade;
use App\Models\TeacherGradeSubject;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TeacherGradeSubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $users = User::with(['teacherCourses', 'teacherCourses.grade', 'teacherCourses.subject'])->whereHas('teacherCourses')
            ->when($request->search_item, function ($q, $v) {
                $q->where('name', 'LIKE', "%{$v}%");
            })
            ->orderBy('id')
            ->get();

        return Inertia::render('TeacherAssignment/TeacherAssignment', [
            'users' => $users,
            'exists' => User::with('teacherCourses')->whereHas('teacherCourses')->exists(),
            'teachers' => User::where('role_id', 2)->get(),
            'courses' => Course::with('subject')->get(),
            'grades' => Grade::get(),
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
    public function store(TeacherGradeSubjectRequest $request)
    {
        $validatedData = $request->validated();
        $teacher = User::findOrFail($validatedData['user_id']);
        $teacher->teacherCourses()->sync($validatedData['courses']);
        return to_route('teacher.index', [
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
    public function update(TeacherGradeSubjectRequest $request, User $teacher)
    {
        $validated = $request->validated();
        $courseIds = $validated['courses'] ?? [];
        $teacher->teacherCourses()->sync($courseIds);
        return to_route('teacher.index', [
            'search_item' => $request->search_item,
        ])->with('message', 'Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($teacher, Request $request)
    {
        switch ($teacher) {
            case 'all':
                TeacherGradeSubject::query()->delete();
                break;

            default:
                $search_id = $teacher == 'param' ? $request->selected_ids : [$teacher];
                TeacherGradeSubject::whereIn('user_id', $search_id)->delete();
                break;
        }
        return to_route('teacher.index', [
            'search_item' => $request->search_item,
        ])->with('message', 'Deleted Successfully!');
    }
}
