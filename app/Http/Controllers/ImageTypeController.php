<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImageTypeRequest;
use App\Models\ImageType;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ImageTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $image_types = ImageType::when($request->search_item, fn($q, $v) => $q
            ->where('name', 'LIKE', '%'. $v .'%'))->paginate(10);

        $exists = ImageType::exists();

        return Inertia::render('ImageType/ImageType', [
            'image_types' => $image_types,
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
    public function store(ImageTypeRequest $request)
    {
        $validatedData = $request->validated();
        ImageType::create($validatedData);
        return to_route('image_type.index')->with('message', 'Created Successfully!');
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
    public function update(ImageTypeRequest $request, ImageType $image_type)
    {
        $validatedData = $request->validated();
        $image_type->update($validatedData);
        return to_route('image_type.index')->with('message', 'Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($image_type, Request $request)
    {
        switch ($image_type) {
            case 'all':
                ImageType::query()->delete();
                break;

            default:
                $search_id = $image_type == 'param' ? $request->selected_ids : [$image_type];
                ImageType::whereIn('id', $search_id)->delete();
                break;
        }
        return to_route('image_type.index')->with('message', 'Deleted Successfully!');
    }
}
