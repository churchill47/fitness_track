@extends('layouts.app')

@section('title', 'FAQ - FitPulse')

@section('content')
<section class="features">
    <div class="container">
        <h2 class="section-title">Frequently Asked Questions</h2>
        <div class="features-grid">
            @foreach($faqs as $faq)
                <div class="feature-card">
                    <h3 class="feature-title">{{ $faq->question }}</h3>
                    <p class="feature-description">{{ $faq->answer }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection