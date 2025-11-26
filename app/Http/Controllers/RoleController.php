<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoleRequest;
use App\Models\Role;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $roles = Role::when($request->search_item, fn($q, $v) => $q
            ->where('name', 'LIKE', '%'. $v .'%'))->paginate(10)->withQueryString();


        $exists = Role::exists();

        return Inertia::render('Role/Role', [
            'roles' => $roles,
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
    public function store(RoleRequest $request)
    {
        $validatedData = $request->validated();
        Role::create($validatedData);
        return to_route('role.index', [
            'search_item' => $request->search_item,
            'page' => $request->page,
        ])->with('message', 'Created Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RoleRequest $request, Role $role)
    {
        $validatedData = $request->validated();
        $role->update($validatedData);
        return to_route('role.index', [
            'search_item' => $request->search_item,
            'page' => $request->page,
        ])->with('message', 'Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($role, Request $request)
    {
        switch ($role) {
            case 'all':
                Role::query()->delete();
                break;

            default:
                $search_id = $role == 'param' ? $request->selected_ids : [$role];
                Role::whereIn('id', $search_id)->delete();
                break;
        }
        return to_route('role.index', [
            'search_item' => $request->search_item,
            'page' => $request->page,
        ])->with('message', 'Deleted Successfully!');
    }
}
