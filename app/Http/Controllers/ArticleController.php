<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Page;

class ArticleController extends Controller
{
    public function index() {
        $pageSize = request()->integer('pageSize', 6);
        $pageSize = $pageSize > 0 ? $pageSize : 6;

        $articles = Article::with(['paragraphs'])->paginate($pageSize);
        $pages = Page::all();

        return view('index', [
            'articles' => $articles,
            'pages' => $pages
        ]);
    }

    public function details($id) {
        $article = Article::find($id);
        // $article = Article::find($id)::with(['paragraphs']);
        $pages = Page::all();

        return view('details', [
            'article' => $article,
            'pages' => $pages
        ]);
    }

}
