<?php

namespace App\Http\Controllers;

use App\Models\Major;
use App\Models\Program;
use Inertia\Inertia;

class AcademicController extends Controller
{
    public function index() {
        $majors = Major::with([
            'class_types.programs' => function ($query) {
                $query->orderBy('unit_no', 'asc');
            },
            'class_types.programs.unit_owner'
        ])->get();

        return Inertia::render('Academic', [
            'majors' => $majors,
        ]);
    }
}
