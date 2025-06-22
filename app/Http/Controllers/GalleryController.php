<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\ImageType;
use Illuminate\Http\Request;
use Inertia\Inertia;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Gallery::query();

        if ($request->image_type_id) {
            $query->where('image_type_id', $request->image_type_id);
        }

        $images = $query->with('image_type')->paginate(10);
        $imageTypes = ImageType::get();

        return Inertia::render('Gallery', [
            'images' => $images,
            'imageTypes' => $imageTypes,
            'filter' => $request->image_type_id ?: '',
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
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Gallery $gallery)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Gallery $gallery)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Gallery $gallery)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Gallery $gallery)
    {
        //
    }
}
