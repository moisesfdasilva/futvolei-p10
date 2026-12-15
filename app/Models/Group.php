<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Group extends Model {
    protected $table = 'groups';
    protected $fillable = [
        'name',
        'start_time',
        'end_time',
        'type',
        'active'
    ];

    public function court() {
        return $this->belongsTo(Court::class);
    }

    public function coach() {
        return $this->belongsTo(Coach::class);
    }

    public function assistants() {
        return $this->hasMany(Assistant::class);
    }

    public function sessions() {
        return $this->hasMany(Session::class);
    }
}
