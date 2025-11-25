<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index($articleId)
    {
        Article::findOrFail($articleId);
        $comments = Comment::where('article_id', $articleId)->get();
        return response()->json($comments);
    }
    public function store(Request $request, $articleId)
    {
        $request->validate([
            'comment' => 'required'
        ]);
        $article = Article::findOrFail($articleId);
        $comment = Comment::create([
            'article_id' => $article->id,
            'user_id' => auth()->id(),
            'comment' => $request->comment
        ]);
        return response()->json([
            'comment' => $comment,
            'message' => 'Comment created'
        ]);
    }
    public function show($articleId, $commentId)
    {
        $comment = Comment::where('article_id', $articleId)->where('id', $commentId)->firstOrFail();
        return response()->json($comment);
    }
    public function update(Request $request, $articleId, $commentId)
    {
        $request->validate([
            'comment' => 'sometimes'
        ]);
        $comment = Comment::where('article_id', $articleId)->where('id', $commentId)->firstOrFail();
        if($comment->user_id != auth()->id()){
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        $comment->update(['comment'=>$request->comment]);
        return response()->json($comment);
    }
    public function destroy($articleId, $commentId)
    {
        $comment = Comment::where('article_id', $articleId)->where('id', $commentId)->firstOrFail();
        if($comment->user_id != auth()->id()){
            return response()->json(['error' => 'Unauthorized'], 401);
        }
        $comment->delete();
        return response()->json(null, 204);
    }
}
