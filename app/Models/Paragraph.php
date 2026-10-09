<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paragraph extends Model {
    protected $table = 'articles';
    protected $fillable = ['text', 'article_id'];

    public function article() {
        return $this->belongsTo(Article::class);
    }
}
