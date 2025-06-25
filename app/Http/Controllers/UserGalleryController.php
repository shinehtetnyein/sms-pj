<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\ImageType;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserGalleryController extends Controller
{
    public function index(Request $request){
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
}
