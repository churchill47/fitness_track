@extends('layouts.app')

@section('title', 'About Us - FitPulse')

@section('content')
<section class="features">
    <div class="container">
        <h2 class="section-title">About Us</h2>
        <p class="feature-description" style="text-align: center; max-width: 800px; margin: 0 auto 3rem;">Welcome to our gym! We are dedicated to helping you achieve your fitness goals. Our state-of-the-art facility is equipped with the latest equipment, and our certified trainers are here to guide you every step of the way. Whether you're a beginner or a seasoned athlete, we have a program that's right for you. Join our community and start your fitness journey today!</p>

        <h2 class="section-title" style="margin-top: 4rem;">Our Team</h2>
        <div class="features-grid">
            @foreach($teamMembers as $teamMember)
                <div class="feature-card">
                    <h3 class="feature-title">{{ $teamMember->name }}</h3>
                    <p class="feature-description"><strong>{{ $teamMember->position }}</strong></p>
                    <p class="feature-description">{{ $teamMember->bio }}</p>
                </div>
            @endforeach
        </div>

        <h2 class="section-title" style="margin-top: 4rem;">Testimonials</h2>
        <div class="features-grid">
            @foreach($testimonials as $testimonial)
                <div class="feature-card">
                    <p class="feature-description">"{{ $testimonial->content }}"</p>
                    <p class="feature-description" style="text-align: right;"><em>- {{ $testimonial->author }}</em></p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection