<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Court extends Model {
    protected $table = 'courts';
    protected $fillable = [
        'name',
        'dimension',
        'structure',
        'active',
    ];

    public function groups() {
        return $this->hasMany(Group::class);
    }
}
