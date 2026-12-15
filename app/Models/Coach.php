<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coach extends Model {
    protected $table = 'coaches';
    protected $fillable = [
        'id_user',
        'professional_registration',
        'issuing_authority'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function groups() {
        return $this->hasMany(Group::class);
    }
}
