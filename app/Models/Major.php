<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Major extends Model
{
    public function alumnis(){
        return $this->hasMany(Alumni::class);
    }

    public function class_types(){
        return $this->hasMany(ClassType::class);
    }
}
