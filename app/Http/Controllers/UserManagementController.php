<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Models\Grade;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class UserManagementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $users = User::with(['role', 'grade'])
            ->whereNot('id', Auth::user()->id)
            ->when($request->search_item, fn($q, $v) => $q
                ->where('name', 'LIKE', '%'. $v .'%'))->paginate(10)->withQueryString();

        $exists = User::whereNot('id', Auth::user()->id)->exists();

        return Inertia::render('UserManagement/User', [
            'users' => $users,
            'grades' => Grade::get(),
            'roles' => Role::get(),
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
    public function store(UserRequest $request)
    {
        $validatedData = $request->validated();
        $validatedData['password'] = Hash::make($request->password);
        User::create($validatedData);
        return to_route('user.index', [
            'search_item' => $request->search_item,
            'page' => $request->page,
        ])->with('message', 'Created Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UserRequest $request, User $user)
    {
        $validatedData = $request->validated();
        $validatedData['password'] = Hash::make($request->password);
        $user->update($validatedData);
        return to_route('user.index', [
            'search_item' => $request->search_item,
            'page' => $request->page,
        ])->with('message', 'Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($user, Request $request)
    {
        switch ($user) {
            case 'all':
                User::whereNot('id', Auth::user()->id)->delete();
                break;

            default:
                $search_id = $user == 'param' ? $request->selected_ids : [$user];
                User::whereIn('id', $search_id)->delete();
                break;
        }
        return to_route('user.index', [
            'search_item' => $request->search_item,
            'page' => $request->page,
        ])->with('message', 'Deleted Successfully!');
    }
}
