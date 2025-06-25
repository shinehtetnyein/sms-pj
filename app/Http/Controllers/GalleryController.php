<?php

namespace App\Http\Controllers;

use App\Http\Requests\GalleryRequest;
use App\Models\Gallery;
use App\Models\ImageType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $image_types = ImageType::get();
        $galleries = Gallery::query();

        $galleries->when($request->search_item, fn($q, $v) => $q
            ->where('image_type_id', $v));

        $_galleries = $galleries->with('image_type')->paginate(10);
        $exists = Gallery::exists();

        return Inertia::render('AdminGallery/AdminGallery', [
            'galleries' => $_galleries,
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
    public function store(GalleryRequest $request)
    {
        $path = $request->image_path ? Storage::disk('upload')->put('gallery', $request->image_path) : null;
        $validatedData = $request->validated();
        $validatedData['image_path'] = $path;
        Gallery::create($validatedData);
        return to_route('gallery.index')->with('message', 'Created Successfully!');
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
    public function update(GalleryRequest $request, Gallery $gallery)
    {
        if ($request->image_path) {
            if ($request->image_path != $gallery->image_path) {
                $path = Storage::disk('upload')->put('gallery', $request->image_path);
                $old = $gallery->image_path;
                if ($old) {
                    Storage::disk('upload')->delete($old);
                }
            } else {
                $path = $request->image_path;
            }
        } else {
            $path = $gallery->image_path;
        }
        $validatedData = $request->validated();
        $validatedData['image_path'] = $path;
        $gallery->update($validatedData);
        return to_route('gallery.index')->with('message', 'Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($gallery, Request $request)
    {
        switch ($gallery) {
            case 'all':
                Gallery::each(function ($gallery) {
                    if ($gallery->image_path) {
                        Storage::disk('upload')->delete($gallery->image_path);
                    }
                    $gallery->delete();
                });
                break;

            default:
                $search_id = $gallery == 'param' ? $request->selected_ids : [$gallery];
                $galleries = Gallery::whereIn('id', $search_id)->get();
                foreach ($galleries as $gallery) {
                    if ($gallery->image_path) {
                        Storage::disk('upload')->delete($gallery->image_path);
                    }
                    $gallery->delete();
                }
                break;
        }
        return to_route('gallery.index')->with('message', 'Deleted Successfully!');
    }
}
