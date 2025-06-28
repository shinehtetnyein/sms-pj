<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    public function class_type(){
        return $this->belongsTo(ClassType::class);
    }

    public function unit_owner(){
        return $this->belongsTo(UnitOwner::class);
    }
}
