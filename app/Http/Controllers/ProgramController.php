<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProgramRequest;
use App\Models\ClassType;
use App\Models\Program;
use App\Models\UnitOwner;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProgramController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Program::query();

        $query->when($request->search_item, fn($q, $v) => $q
            ->where('unit_no', 'LIKE', "%{$v}%")
            ->orWhere('unit_title', 'LIKE', "%{$v}%")
            ->orWhere('unit_code', $v))
            ->when($request->class_search, fn($q, $v) => $q
            ->where('class_type_id', $v))
            ->when($request->unit_search, fn($q, $v) => $q
            ->where('unit_owner_id', $v));

        $programs = $query->with('class_type.major', 'unit_owner')->paginate(10);
        $class_types = ClassType::with('major')->get();
        $unit_owners = UnitOwner::get();
        $exists = Program::exists();

        return Inertia::render('Program/Program', [
            'programs' => $programs,
            'exists' => $exists,
            'class_types' => $class_types,
            'unit_owners' => $unit_owners,
            'search_item' => $request->search_item,
            'class_search_item' => $request->class_search,
            'unit_search_item' => $request->unit_search,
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
    public function store(ProgramRequest $request)
    {
        $validatedData = $request->validated();
        Program::create($validatedData);
        return to_route('program.index')->with('message', 'Created Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Program $program)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Program $program)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProgramRequest $request, Program $program)
    {
        $validatedData = $request->validated();
        $program->update($validatedData);
        return to_route('program.index')->with('message', 'Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($program, Request $request)
    {
        switch ($program) {
            case 'all':
                Program::query()->delete();
                break;

            default:
                $search_id = $program == 'param' ? $request->selected_ids : [$program];
                Program::whereIn('id', $search_id)->delete();
                break;
        }
        return to_route('program.index')->with('message', 'Deleted Successfully!');
    }
}
