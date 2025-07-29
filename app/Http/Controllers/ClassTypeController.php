<?php

namespace App\Http\Controllers;

use App\Http\Requests\ClassTypeRequest;
use App\Models\ClassType;
use App\Models\Major;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ClassTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $class_types = ClassType::when($request->search_item, fn($q, $v) => $q
            ->where('name', 'LIKE', '%'. $v .'%'))->with('major')->paginate(10);

        $exists = ClassType::exists();

        return Inertia::render('ClassType/ClassType', [
            'class_types' => $class_types,
            'majors' => Major::get(),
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
    public function store(ClassTypeRequest $request)
    {
        $validatedData = $request->validated();
        ClassType::create($validatedData);
        return to_route('class_type.index')->with('message', 'Created Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(ClassType $classType)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ClassType $classType)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ClassTypeRequest $request, ClassType $class_type)
    {
        $validatedData = $request->validated();
        $class_type->update($validatedData);
        return to_route('class_type.index')->with('message', 'Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($class_type, Request $request)
    {
        switch ($class_type) {
            case 'all':
                ClassType::query()->delete();
                break;

            default:
                $search_id = $class_type == 'param' ? $request->selected_ids : [$class_type];
                ClassType::whereIn('id', $search_id)->delete();
                break;
        }
        return to_route('class_type.index')->with('message', 'Deleted Successfully!');
    }
}
