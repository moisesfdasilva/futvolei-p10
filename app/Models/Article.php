<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model {
    protected $table = 'articles';
    protected $fillable = [
        'title',
        'subtitle',
        'url_img',
        'user_cpf',
        'source'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function paragraphs() {
        return $this->hasMany(Paragraph::class);
    }
}
