<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserAlumniController extends Controller
{
    public function index(){
        $alumnis = Alumni::get();

        return Inertia::render('Alumni', [
            'alumnis' => $alumnis,
        ]);
    }
}
