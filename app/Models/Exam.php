<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    public function course(){
        return $this->belongsTo(Course::class);
    }
}
