<?php

namespace App\Http\Controllers;

use App\Http\Requests\MajorRequest;
use App\Models\Major;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MajorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $majors = Major::when($request->search_item, fn($q, $v) => $q
            ->where('name', 'LIKE', '%'. $v .'%'))->paginate(10);

        $exists = Major::exists();

        return Inertia::render('Major/Major', [
            'majors' => $majors,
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
    public function store(MajorRequest $request)
    {
        $validatedData = $request->validated();
        Major::create($validatedData);
        return to_route('major.index')->with('message', 'Created Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(MajorRequest $request, Major $major)
    {
        $validatedData = $request->validated();
        $major->update($validatedData);
        return to_route('major.index')->with('message', 'Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($major, Request $request)
    {
        switch ($major) {
            case 'all':
                Major::query()->delete();
                break;

            default:
                $search_id = $major == 'param' ? $request->selected_ids : [$major];
                Major::whereIn('id', $search_id)->delete();
                break;
        }
        return to_route('major.index')->with('message', 'Deleted Successfully!');
    }
}
