<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AthleteSession extends Model {
    protected $table = 'athlete_sessions';
    protected $fillable = [
        'id_athlete',
        'id_group'
    ];

    public function athlete() {
        return $this->hasMany(Athlete::class);
    }
}
