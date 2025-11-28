<?php

namespace App\Http\Controllers;

use App\Http\Requests\AttendanceRequest;
use App\Models\Attendance;
use App\Models\Grade;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class AttendanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $attendances = Attendance::with('grade', 'student', 'teacher')
                        ->when($request->search_item, function ($q, $v) {
                            $q->where(function ($q2) use ($v) {
                                $q2->whereHas('student', fn($q3) => $q3->where('name', 'LIKE', "%{$v}%"))
                                ->orWhereHas('teacher', fn($q3) => $q3->where('name', 'LIKE', "%{$v}%"));
                            });
                        })
                        ->when($request->search_room, fn($q, $v) => $q->where('room', $v))
                        ->when($request->search_grade, fn($q, $v) => $q->where('grade_id', $v))
                        ->paginate(10)->withQueryString();

        $exists = Attendance::exists();
        $students = User::where('role_id', 4)->get();
        $grades = Grade::get();

        return Inertia::render('Attendance/Attendance', [
            'attendances' => $attendances,
            'students' => $students,
            'grades' => $grades,
            'exists' => $exists,
            'search_item' => $request->search_item,
            'search_room' => $request->search_room,
            'search_grade' => $request->search_grade,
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
    public function store(AttendanceRequest $request)
    {
        $validated = $request->validated();

        $gradeId = $validated['grade_id'];
        $room = $validated['room'];
        $attendedStudentIds = $validated['attendedStudentIds'] ?? [];

        $students = User::where('role_id', 4)
                    ->where('grade_id', $gradeId)
                    ->where('room', $room)
                    ->get();

        foreach ($students as $student) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'date' => now()->toDateString(),
                    'grade_id' => $gradeId,
                    'room' => $room,
                ],
                [
                    'teacher_id' => Auth::user()->id,
                    'attend' => in_array($student->id, $attendedStudentIds),
                ]
            );
        }

        return to_route('attendance.index', [
            'search_item' => $request->search_item,
            'search_room' => $request->search_room,
            'search_grade' => $request->search_grade,
            'page' => $request->page,
        ])->with('message', 'Attendance recorded successfully!');
    }


    /**
     * Display the specified resource.
     */
    public function show(Attendance $attendance)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Attendance $attendance)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AttendanceRequest $request, Attendance $attendance)
    {

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($attendance, Request $request)
    {
        switch ($attendance) {
            case 'all':
                Attendance::query()->delete();
                break;

            default:
                $search_id = $attendance == 'param' ? $request->selected_ids : [$attendance];
                Attendance::whereIn('id', $search_id)->delete();
                break;
        }
        return to_route('attendance.index', [
            'search_item' => $request->search_item,
            'search_room' => $request->search_room,
            'search_grade' => $request->search_grade,
            'page' => $request->page,
        ])->with('message', 'Deleted Successfully!');
    }
}
