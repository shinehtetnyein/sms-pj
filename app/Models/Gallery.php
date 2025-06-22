<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    public function image_type(){
        return $this->belongsTo(ImageType::class);
    }
}
