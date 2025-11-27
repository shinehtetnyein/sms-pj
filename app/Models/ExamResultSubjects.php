<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExamResultSubjects extends Model
{
    public function exam_result(){
        return $this->belongsTo(ExamResult::class);
    }

    public function course(){
        return $this->belongsTo(Course::class);
    }
}
