<?php

namespace App\Http\Controllers;

use App\Http\Requests\HomeworkSubmissionRequest;
use App\Models\Homework;
use App\Models\HomeworkSubmission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class HomeworkSubmissionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $homework_submissions = HomeworkSubmission::with('homework', 'user', 'homework.course.grade', 'homework.course.subject')
            ->when($request->search_item, function ($q, $v) {
                $q->whereHas('homework', function ($q2) use ($v) {
                    $q2->where('title', 'LIKE', "%{$v}%");
                });
            })->when(Auth::user()->role_id == 4, function($q) {
                $q->where('user_id', Auth::user()->id);
            })
            ->get();

        $homeworkSubmissionsByTitle = $homework_submissions->groupBy(fn($homework_submission) => $homework_submission->homework->title);
        $homeworks = Homework::with('course', 'user')->when(Auth::user()->role_id == 4, function($q) {
                        $q->whereHas('course', function ($q2) {
                            $q2->where('grade_id', Auth::user()->grade_id);
                        })->where('room', Auth::user()->room);
                    })->get();

        return Inertia::render('HomeworkSubmission/HomeworkSubmission', [
            'exists' => HomeworkSubmission::when(Auth::user()->role_id == 4, function($q) {
                $q->where('user_id', Auth::user()->id);
            })->exists(),
            'homeworkSubmissionsByTitle' => $homeworkSubmissionsByTitle,
            'users' => User::where('role_id', 4)->get(),
            'homeworks' => $homeworks,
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
    public function store(HomeworkSubmissionRequest $request)
    {
        $validatedData = $request->validated();
        $path = Storage::disk('upload')->put('homework', $validatedData['attachment']);
        $validatedData['attachment'] = $path;
        HomeworkSubmission::create($validatedData);
        return to_route('homework_submission.index', [
            'search_item' => $request->search_item,
        ])->with('message', 'Created Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(HomeworkSubmission $homework_submission)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(HomeworkSubmission $homework_submission)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(HomeworkSubmissionRequest $request, HomeworkSubmission $homework_submission)
    {
        $validatedData = $request->validated();
        if ($request->hasFile('attachment')) {
            if ($homework_submission->attachment) {
                Storage::disk('upload')->delete($homework_submission->attachment);
            }
            $validatedData['attachment'] = Storage::disk('upload')->put('homework', $request->file('attachment'));
        } else {
            $validatedData['attachment'] = $homework_submission->attachment;
        }
        $homework_submission->update($validatedData);
        return to_route('homework_submission.index', [
            'search_item' => $request->search_item,
        ])->with('message', 'Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($homework_submission, Request $request)
    {
        switch ($homework_submission) {
            case 'all':
                HomeworkSubmission::where('user_id', Auth::user()->id)->each(function ($homework_submission) {
                    if ($homework_submission->attachment) {
                        Storage::disk('upload')->delete($homework_submission->attachment);
                    }
                    $homework_submission->delete();
                });
                break;

            default:
                $search_id = $homework_submission == 'param' ? $request->selected_ids : [$homework_submission];
                $homework_submissions = HomeworkSubmission::whereIn('id', $search_id)->get();
                foreach ($homework_submissions as $homework_submission) {
                    if ($homework_submission->attachment) {
                        Storage::disk('upload')->delete($homework_submission->attachment);
                    }
                    $homework_submission->delete();
                }
                break;
        }

        return to_route('homework_submission.index', [
            'search_item' => $request->search_item,
        ])->with('message', 'Deleted Successfully!');
    }
}
