<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Session extends Model {
    protected $table = 'sessions';
    protected $fillable = [
        'id',
        'date',
        'content'
    ];

    public function group() {
        return $this->belongTo(Group::class);
    }

    public function lessonAttendances() {
        return $this->hasMany(LessonAttendance::class);
    }
}