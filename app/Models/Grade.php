<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    public function courses() {
        return $this->hasMany(Course::class);
    }

    public function subjects() {
        return $this->belongsToMany(Subject::class, 'courses');
    }

    public function users(){
        return $this->hasMany(User::class);
    }
    public function homework(){
        return $this->hasManyThrough(Homework::class, Course::class);
    }
}
