<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomeworkSubmission extends Model
{
    public function homework(){
        return $this->belongsTo(Homework::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
}
