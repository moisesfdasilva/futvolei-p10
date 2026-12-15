<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Athlete extends Model {
    protected $table = 'athletes';
    protected $fillable = [
        'id_user',
    ];
    
    public function session() {
        return $this->belongTo(Session::class);
    }

    public function lessonAttendance() {
        return $this->hasMany(LessonAttendance::class);
    }
}
