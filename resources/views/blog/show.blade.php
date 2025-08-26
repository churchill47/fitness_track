@extends('layouts.app')

@section('title', $post->title . ' - Blog')

@section('content')
<section class="features">
    <div class="container">
        <div class="feature-card" style="width: 100%; max-width: 800px; margin: 0 auto;">
            <h1 class="feature-title">{{ $post->title }}</h1>
            <p class="feature-description">{{ $post->content }}</p>
            <p class="feature-description" style="font-size: 0.9em; opacity: 0.7;">By {{ $post->author }} on {{ $post->created_at->format('M d, Y') }}</p>
            <div style="margin-top: 1rem;">
                @foreach($post->categories as $category)
                    <a href="{{ route('blog.category', $category) }}" style="display: inline-block; background-color: #3b82f6; color: white; padding: 5px 10px; border-radius: 5px; text-decoration: none; margin-right: 5px; font-size: 0.8em;">{{ $category->name }}</a>
                @endforeach
            </div>

            @auth
                <div style="margin-top: 2rem;">
                    <a href="{{ route('posts.edit', $post) }}" class="btn-primary" style="text-decoration: none; margin-right: 10px;">Edit Post</a>
                    <form action="{{ route('posts.destroy', $post) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-secondary" style="border: none; cursor: pointer;" onclick="return confirm('Are you sure you want to delete this post?')">Delete Post</button>
                    </form>
                </div>
            @endauth
        </div>

        <div class="feature-card" style="width: 100%; max-width: 800px; margin: 3rem auto 0;">
            <h3 class="feature-title">Comments</h3>

            @foreach($post->comments as $comment)
                <div style="margin-bottom: 1.5rem; padding-bottom: 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.1);">
                    <h5 style="margin-bottom: 0.5rem; font-size: 1.2em;">{{ $comment->author }}</h5>
                    <p style="opacity: 0.9;">{{ $comment->content }}</p>

                    @auth
                        <form action="{{ route('comments.destroy', $comment) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-secondary" style="border: none; cursor: pointer; font-size: 0.8em; padding: 5px 10px;" onclick="return confirm('Are you sure you want to delete this comment?')">Delete</button>
                        </form>
                    @endauth
                </div>
            @endforeach

            <h3 class="feature-title" style="margin-top: 3rem;">Leave a Comment</h3>

            <form method="POST" action="{{ route('comments.store', $post) }}">
                @csrf

                <div style="margin-bottom: 15px;">
                    <label for="author" style="display: block; margin-bottom: 5px; font-weight: bold;">Name</label>
                    <input type="text" id="author" name="author" required style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ccc; background-color: rgba(255,255,255,0.1); color: white;">
                </div>

                <div style="margin-bottom: 15px;">
                    <label for="content" style="display: block; margin-bottom: 5px; font-weight: bold;">Comment</label>
                    <textarea id="content" name="content" rows="3" required style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ccc; background-color: rgba(255,255,255,0.1); color: white;"></textarea>
                </div>

                <button type="submit" class="btn-primary" style="border: none; cursor: pointer;">Submit Comment</button>
            </form>
        </div>
    </div>
</section>
@endsection