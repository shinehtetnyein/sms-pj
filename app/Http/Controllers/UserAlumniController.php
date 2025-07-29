<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\Major;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserAlumniController extends Controller
{
    public function index(Request $request){

        $alumnis = Alumni::when($request->major, fn($q, $v) => $q->where('major_id', $v))
                        ->when($request->year, fn($q, $v) => $q->where('year', 'LIKE', "%{$v}%"))
                        ->when($request->student_name, fn($q, $v) => $q->where('student_name', 'LIKE', "%{$v}%"))
                        ->with('major')
                        ->paginate(10);

        $majors = Major::get();

        return Inertia::render('Alumni', [
            'alumnis' => $alumnis,
            'filter_major' => $request->major,
            'filter_year' => $request->year,
            'filter_student_name' => $request->student_name,
            'majors' => $majors,
        ]);
    }
}
