<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LessonAttendance extends Model {
    protected $table = 'lesson_attendances';
    protected $fillable = [
        'day',
        'status',
        'observation'
    ];

    public function sessions() {
        return $this->hasMany(Session::class);
    }

    public function athletes() {
        return $this->hasMany(Athlete::class);
    }
}
