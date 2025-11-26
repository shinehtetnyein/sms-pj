<?php

namespace App\Http\Controllers;

use App\Http\Requests\LibraryRequest;
use App\Models\Library;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class LibraryController extends Controller
{
    public function index(Request $request)
    {
        $libraries = Library::when($request->search_item, fn($q, $v) => $q
            ->where('name', 'LIKE', '%'. $v .'%'))->paginate(10)->withQueryString();


        $exists = Library::exists();

        return Inertia::render('Library/Library', [
            'libraries' => $libraries,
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
    public function store(LibraryRequest $request)
    {
        $validatedData = $request->validated();
        $path = Storage::disk('upload')->put('library', $validatedData['book']);
        $validatedData['book'] = $path;
        Library::create($validatedData);
        return to_route('library.index', [
            'search_item' => $request->search_item,
            'page' => $request->page,
        ])->with('message', 'Created Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Library $library)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Library $library)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(LibraryRequest $request, Library $library)
    {
        $validated = $request->validated();
        if ($request->hasFile('book')) {
            if ($library->book) {
                Storage::disk('upload')->delete($library->book);
            }
            $validated['book'] = Storage::disk('upload')->put('library', $request->file('book'));
        } else {
            $validated['book'] = $library->book;
        }

        $library->update($validated);

        return to_route('library.index', [
            'search_item' => $request->search_item,
            'page' => $request->page,
        ])->with('message', 'Updated Successfully!');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($library, Request $request)
    {
        switch ($library) {
            case 'all':
                Library::each(function ($library) {
                    if ($library->book) {
                        Storage::disk('upload')->delete($library->book);
                    }
                    $library->delete();
                });
                break;

            default:
                $search_id = $library == 'param' ? $request->selected_ids : [$library];
                $libraries = Library::whereIn('id', $search_id)->get();
                foreach ($libraries as $library) {
                    if ($library->book) {
                        Storage::disk('upload')->delete($library->book);
                    }
                    $library->delete();
                }
                break;
        }
        return to_route('library.index', [
            'search_item' => $request->search_item,
            'page' => $request->page,
        ])->with('message', 'Deleted Successfully!');
    }
}
