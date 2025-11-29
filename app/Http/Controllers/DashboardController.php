<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\User;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $teacherCount = User::where('role_id', 2)->count();
        $studentCount = User::where('role_id', 4)->count();

        $grades = Grade::withCount('homework')->with('users')->get();

        $barChartData = [
            'labels' => $grades->pluck('name')->toArray(), // must be array
            'datasets' => [
                [
                    'label' => 'Students',
                    'data' => $grades->map(fn($grade) => $grade->users->count())->toArray(),
                    'backgroundColor' => '#10B981',
                ]
            ]
        ];

        $homeworkChartData = [
            'labels' => $grades->pluck('name')->toArray(),
            'datasets' => [
                [
                    'label' => 'Homeworks',
                    'data' => $grades->pluck('homework_count')->toArray(),
                    'backgroundColor' => '#6366F1',
                ]
            ]
        ];

        return Inertia::render('Dashboard', [
            'teacherCount' => $teacherCount,
            'studentCount' => $studentCount,
            'barChartData' => $barChartData,
            'homeworkChartData' => $homeworkChartData,
        ]);
    }
}

