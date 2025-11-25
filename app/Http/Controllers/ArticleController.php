<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::all();
        return response()->json($articles);
    }
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'body' => 'required',
        ]);
        $article = Article::create($request->all());
        return response()->json($article);
    }
    public function show($id)
    {
        $article = Article::findOrFail($id);
        return response()->json($article);
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'sometimes',
            'body' => 'sometimes',
        ]);
        $article = Article::findOrFail($id);
        $article->update($request->all());
        return response()->json($article, 200);
    }
    public function destroy($id)
    {
        $article = Article::findOrFail($id);
        $article->delete();
        return response()->json(null, 204);
    }
}
