<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Timetable extends Model
{
    public function slots()
    {
        return $this->hasMany(TimetableSlot::class);
    }

    public function grade()
    {
        return $this->belongsTo(Grade::class);
    }

}
