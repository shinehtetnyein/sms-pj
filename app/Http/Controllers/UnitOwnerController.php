<?php

namespace App\Http\Controllers;

use App\Http\Requests\UnitOwnerRequest;
use App\Models\UnitOwner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class UnitOwnerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $unit_owners = UnitOwner::when($request->search_item, fn($q, $v) => $q
            ->where('name', 'LIKE', '%'. $v .'%'))->paginate(10);

        $exists = UnitOwner::exists();

        return Inertia::render('UnitOwner/UnitOwner', [
            'unit_owners' => $unit_owners,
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
    public function store(UnitOwnerRequest $request)
    {
        $path = $request->logo_path ? Storage::disk('upload')->put('unit_owner', $request->logo_path) : null;
        $validatedData = $request->validated();
        $validatedData['logo_path'] = $path;
        UnitOwner::create($validatedData);
        return to_route('unit_owner.index')->with('message', 'Created Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(UnitOwner $unitOwner)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(UnitOwner $unitOwner)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UnitOwnerRequest $request, UnitOwner $unit_owner)
    {
        if ($request->logo_path) {
            if ($request->logo_path != $unit_owner->logo_path) {
                $path = Storage::disk('upload')->put('unit_owner', $request->logo_path);
                $old = $unit_owner->logo_path;
                if ($old) {
                    Storage::disk('upload')->delete($old);
                }
            } else {
                $path = $request->logo_path;
            }
        } else {
            $path = $unit_owner->logo_path;
        }
        $validatedData = $request->validated();
        $validatedData['logo_path'] = $path;
        $unit_owner->update($validatedData);
        return to_route('unit_owner.index')->with('message', 'Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($unit_owner, Request $request)
    {
        switch ($unit_owner) {
            case 'all':
                UnitOwner::each(function ($unit_owner) {
                    if ($unit_owner->logo_path) {
                        Storage::disk('upload')->delete($unit_owner->logo_path);
                    }
                    $unit_owner->delete();
                });
                break;

            default:
                $search_id = $unit_owner == 'param' ? $request->selected_ids : [$unit_owner];
                $unit_owners = UnitOwner::whereIn('id', $search_id)->get();
                foreach ($unit_owners as $unit_owner) {
                    if ($unit_owner->logo_path) {
                        Storage::disk('upload')->delete($unit_owner->logo_path);
                    }
                    $unit_owner->delete();
                }
                break;
        }
        return to_route('unit_owner.index')->with('message', 'Deleted Successfully!');
    }
}
