<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Models\Article;
use App\Models\TempImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ArticalController extends Controller
{
    //this function is used to get all articles
    public function index()
    {
        $articles = Article::all();
        return response()->json(['status' => true, 'articleCount'=>count($articles), 'data' => $articles]);
    }
    //this function is used to get a single article by id
    public function show($id, Request $request)
    {
        $article = Article::find($id);
        if (!$article) {
            return response()->json(['status' => false, 'message' => 'Article not found'], 404);
        }
        return response()->json(['status' => true, 'data' => $article]);
    }
    //this function is used to create a new article
    public function store(ArticleRequest $request)
    {
        $request->merge(['slug' => Str::slug($request->slug)]);

        if (!$request->validated()) {
            return response()->json(['status' => false, 'message' => 'Validation Error', 'errors' => $request->errors()], 422);
        }
        $article = new Article();
        $article->title = $request->title;
        $article->content = $request->content;
        $article->slug = Str::slug($request->slug);
        $article->status = $request->input('status', 1);
        $article->author = $request->input('author', 'Admin');
        if ($request->imageId > 0) {
            $tempImage = TempImage::find($request->imageId);
            if ($tempImage) {
                $article->image = $tempImage->name;
            }
        }
        if (!$article->auther) {
            $article->author = 'Admin';
        }
        if ($article->save()) {
            return response()->json(['status' => true, 'message' => 'Article created successfully', 'data' => $article], 201);
        } else {
            return response()->json(['status' => false, 'message' => 'Failed to create article'], 500);
        }
    }
    //this function is used to update an existing article
    public function update($id, UpdateArticleRequest $request)
    {
        $article = Article::find($id);
        if (!$article) {
            return response()->json(['status' => false, 'message' => 'Article not found'], 404);
        }
        if (!$request->validated()) {
            return response()->json(['status' => false, 'message' => 'Validation Error', 'errors' => $request->errors()], 422);
        }
        $article->title = $request->title;
        $article->content = $request->content;
        $article->slug = Str::slug($request->slug);
        $article->status = $request->input('status', $article->status);
        $article->author = $request->input('author', $article->auther);
        if ($request->imageId > 0) {
            $tempImage = TempImage::find($request->imageId);
            if ($tempImage) {
                $article->image = $tempImage->name;
            }
        }
        if ($article->save()) {
            return response()->json(['status' => true, 'message' => 'Article updated successfully', 'data' => $article], 200);
        } else {
            return response()->json(['status' => false, 'message' => 'Failed to update article'], 500);
        }
    }
    //this function is used to delete an article
    public function destroy($id)
    {
        $article = Article::find($id);
        if (!$article) {
            return response()->json(['status' => false, 'message' => 'Article not found'], 404);
        }
        if ($article->delete()) {
            return response()->json(['status' => true, 'message' => 'Article deleted successfully'], 200);
        } else {
            return response()->json(['status' => false, 'message' => 'Failed to delete article'], 500);
        }   
    }
}
