<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::all();
        return response()->json(['status' => true, 'articleCount'=>count($articles), 'data' => $articles]);
    }

    public function latestArticles()
    {
        $articles = Article::orderBy('created_at', 'desc')->take(3)->get();
        return response()->json(['status' => true, 'data' => $articles]);
    }
}
