<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Category;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $posts = Post::query()
            ->when($request->search, function ($query, $search) {
                return $query->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            })
            ->paginate(10);

        return view('blog.index', compact('posts'));
    }

    public function show(Post $post)
    {
        return view('blog.show', compact('post'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('blog.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'author' => 'required',
            'categories' => 'required|array',
        ]);

        $post = Post::create($request->only('title', 'content', 'author'));

        $post->categories()->attach($request->categories);

        return redirect()->route('blog')->with('success', 'Post created successfully!');
    }

    public function edit(Post $post)
    {
        $categories = Category::all();
        return view('blog.edit', compact('post', 'categories'));
    }

    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title' => 'required',
            'content' => 'required',
            'author' => 'required',
            'categories' => 'required|array',
        ]);

        $post->update($request->only('title', 'content', 'author'));

        $post->categories()->sync($request->categories);

        return redirect()->route('blog.show', $post)->with('success', 'Post updated successfully!');
    }

    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('blog')->with('success', 'Post deleted successfully!');
    }

    public function category(Category $category)
    {
        $posts = $category->posts()->get();
        return view('blog.index', compact('posts'));
    }
}
