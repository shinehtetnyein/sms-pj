<?php

namespace App\Http\Controllers;

use App\Http\Requests\AlumniRequest;
use App\Models\Alumni;
use App\Models\Major;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class AlumniController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $alumnis = Alumni::query();

        $alumnis->when($request->search_item, fn($q, $v) => $q
            ->where('student_name', 'LIKE', '%'. $v .'%')
            ->orWhere('position', 'LIKE', '%' . $v .'%')
            ->orWhereHas('major', function ($q2) use ($v) {
                $q2->where('name', 'LIKE', '%' . $v . '%');
            }));

        $majors = Major::get();

        $_alumnis = $alumnis->with('major')->paginate(10);
        $exists = Alumni::exists();

        return Inertia::render('AdminAlumni/AdminAlumni', [
            'alumnis' => $_alumnis,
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
    public function store(AlumniRequest $request)
    {
        $path = $request->photo ? Storage::disk('upload')->put('alumnis', $request->photo) : null;
        $validatedData = $request->validated();
        $validatedData['photo'] = $path;
        Alumni::create($validatedData);
        return to_route('alumni.index')->with('message', 'Created Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Alumni $alumni)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Alumni $alumni)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(AlumniRequest $request, $id)
    {
        $alumni = Alumni::find($id);
        if ($request->photo) {
            if ($request->photo != $alumni->photo) {
                $path = Storage::disk('upload')->put('alumnis', $request->photo);
                $old = $alumni->photo;
                if ($old) {
                    Storage::disk('upload')->delete($old);
                }
            } else {
                $path = $request->photo;
            }
        } else {
            $path = $alumni->photo;
        }
        $validatedData = $request->validated();
        $validatedData['photo'] = $path;
        $alumni->update($validatedData);
        return to_route('alumni.index')->with('message', 'Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($alumni, Request $request)
    {
        switch ($alumni) {
            case 'all':
                Alumni::each(function ($alumni) {
                    if ($alumni->photo) {
                        Storage::disk('upload')->delete($alumni->photo);
                    }
                    $alumni->delete();
                });
                break;

            default:
                $search_id = $alumni == 'param' ? $request->selected_ids : [$alumni];
                $alumnis = Alumni::whereIn('id', $search_id)->get();
                foreach ($alumnis as $alumni) {
                    if ($alumni->photo) {
                        Storage::disk('upload')->delete($alumni->photo);
                    }
                    $alumni->delete();
                }
                break;
        }
        return to_route('alumni.index')->with('message', 'Deleted Successfully!');
    }
}
