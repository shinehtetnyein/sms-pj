<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassType extends Model
{
    public function programs(){
        return $this->hasMany(Program::class)->orderBy('unit_no', 'asc');
    }

    public function major(){
        return $this->belongsTo(Major::class);
    }
}
