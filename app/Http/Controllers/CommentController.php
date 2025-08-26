<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Post $post)
    {
        $request->validate([
            'author' => 'required',
            'content' => 'required',
        ]);

        $comment = new Comment();
        $comment->author = $request->author;
        $comment->content = $request->content;

        $post->comments()->save($comment);

        return redirect()->route('blog.show', $post)->with('success', 'Comment added successfully!');
    }

    public function destroy(Comment $comment)
    {
        $post = $comment->post;
        $comment->delete();

        return redirect()->route('blog.show', $post)->with('success', 'Comment deleted successfully!');
    }
}
