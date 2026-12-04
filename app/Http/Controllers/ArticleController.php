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

    public function practice() {
        $pages = Page::all();
        //forma de pagamento

        return view('practice', [
            'pages' => $pages
        ]);
    }

    public function championship() {
        $pages = Page::all();
        //tipo: masculino, feminino ou misto.

        return view('championship', [
            'pages' => $pages
        ]);
    }

    public function rent() {
        $pages = Page::all();
        //produtos
        //forma de pagamento

        return view('rent', [
            'pages' => $pages
        ]);
    }

    public function support() {
        $pages = Page::all();

        return view('technicalSupport', [
            'pages' => $pages
        ]);
    }

    public function login() {
        $pages = Page::all();

        return view('init', [
            'pages' => $pages
        ]);
    }

    public function register() {
        $pages = Page::all();

        return view('register', [
            'pages' => $pages
        ]);
    }

    public function contact() {
        $pages = Page::all();

        return view('contactUs', [
            'pages' => $pages
        ]);
    }

}
