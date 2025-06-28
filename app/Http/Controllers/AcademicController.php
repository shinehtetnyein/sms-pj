<?php

namespace App\Http\Controllers;

use App\Models\ClassType;
use App\Models\Program;
use Inertia\Inertia;

class AcademicController extends Controller
{
    public function index(){
        $class_types = ClassType::with('programs.unit_owner')->get();
        return Inertia::render('Academic', [
            'class_types' => $class_types,
        ]);
    }
}
