<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubjectRequest;
use App\Models\Subject;
use Illuminate\Http\Request;
use Inertia\Inertia;

class SubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $subjects = Subject::when($request->search_item, fn($q, $v) => $q
            ->where('name', 'LIKE', '%'. $v .'%'))->paginate(10)->withQueryString();


        $exists = Subject::exists();

        return Inertia::render('Subject/Subject', [
            'subjects' => $subjects,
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
    public function store(SubjectRequest $request)
    {
        $validatedData = $request->validated();
        Subject::create($validatedData);
        return to_route('subject.index', [
            'search_item' => $request->search_item,
            'page' => $request->page,
        ])->with('message', 'Created Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Subject $subject)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Subject $subject)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(SubjectRequest $request, Subject $subject)
    {
        $validatedData = $request->validated();
        $subject->update($validatedData);
        return to_route('subject.index', [
            'search_item' => $request->search_item,
            'page' => $request->page,
        ])->with('message', 'Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($subject, Request $request)
    {
        switch ($subject) {
            case 'all':
                Subject::query()->delete();
                break;

            default:
                $search_id = $subject == 'param' ? $request->selected_ids : [$subject];
                Subject::whereIn('id', $search_id)->delete();
                break;
        }
        return to_route('subject.index', [
            'search_item' => $request->search_item,
            'page' => $request->page,
        ])->with('message', 'Deleted Successfully!');
    }
}
