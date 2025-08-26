@extends('layouts.app')

@section('title', 'Blog - FitPulse')

@section('content')
<section class="features">
    <div class="container">
        <h2 class="section-title">Our Blog</h2>

        <form action="{{ route('blog') }}" method="GET" style="margin-bottom: 3rem; text-align: center;">
            <div style="display: flex; justify-content: center; gap: 10px;">
                <input type="text" name="search" placeholder="Search for posts..." value="{{ request('search') }}" style="width: 100%; max-width: 400px; padding: 10px; border-radius: 5px; border: 1px solid #ccc; background-color: rgba(255,255,255,0.1); color: white;">
                <button type="submit" class="btn-primary" style="border: none; cursor: pointer; padding: 10px 20px;">Search</button>
            </div>
        </form>

        <div class="features-grid">
            @foreach($posts as $post)
                <div class="feature-card">
                    <h3 class="feature-title"><a href="{{ route('blog.show', $post) }}" style="color: inherit; text-decoration: none;">{{ $post->title }}</a></h3>
                    <p class="feature-description">{{ Str::limit($post->content, 150) }}</p>
                    <p class="feature-description" style="font-size: 0.9em; opacity: 0.7;">By {{ $post->author }} on {{ $post->created_at->format('M d, Y') }}</p>
                    <div style="margin-top: 1rem;">
                        @foreach($post->categories as $category)
                            <a href="{{ route('blog.category', $category) }}" style="display: inline-block; background-color: #3b82f6; color: white; padding: 5px 10px; border-radius: 5px; text-decoration: none; margin-right: 5px; font-size: 0.8em;">{{ $category->name }}</a>
                        @endforeach
                    </div>
                    <a href="{{ route('blog.show', $post) }}" class="btn-primary" style="margin-top: 1.5rem; display: inline-block; text-decoration: none;">Read More</a>
                </div>
            @endforeach
        </div>

        <div style="margin-top: 3rem; text-align: center;">
            {{ $posts->links() }}
        </div>
    </div>
</section>
@endsection