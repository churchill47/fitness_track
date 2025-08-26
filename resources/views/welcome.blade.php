@extends('layouts.app')

@section('title', 'Welcome to FitPulse')

@section('content')
    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="container">
            <div class="hero-content">
                <h1>Transform Your Body,<br>Transform Your Life</h1>
                <p>Join thousands who've discovered their strongest, healthiest self with our cutting-edge fitness programs and expert guidance.</p>
                <div class="hero-buttons">
                    <a href="#join" class="btn-primary">Start Your Journey</a>
                    <a href="#programs" class="btn-secondary">View Programs</a>
                </div>
            </div>
        </div>
        
        <!-- Floating Fitness Icons -->
        <div class="hero-visual">
            <div class="fitness-icon">💪</div>
            <div class="fitness-icon">🏃‍♂️</div>
            <div class="fitness-icon">🏋️‍♀️</div>
            <div class="fitness-icon">⚡</div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-number">15K+</div>
                    <div class="stat-label">Active Members</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">98%</div>
                    <div class="stat-label">Success Rate</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">500+</div>
                    <div class="stat-label">Expert Trainers</div>
                </div>
                <div class="stat-item">
                    <div class="stat-number">24/7</div>
                    <div class="stat-label">Support Available</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features" id="programs">
        <div class="container">
            <h2 class="section-title">Why Choose FitPulse?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <span class="feature-icon">🎯</span>
                    <h3 class="feature-title">Personalized Training</h3>
                    <p class="feature-description">AI-powered workout plans tailored to your fitness level, goals, and preferences. Every rep counts towards your transformation.</p>
                </div>
                <div class="feature-card">
                    <span class="feature-icon">📱</span>
                    <h3 class="feature-title">Smart Technology</h3>
                    <p class="feature-description">Track your progress with our advanced app featuring real-time metrics, workout analytics, and seamless integration with wearables.</p>
                </div>
                <div class="feature-card">
                    <span class="feature-icon">👥</span>
                    <h3 class="feature-title">Expert Community</h3>
                    <p class="feature-description">Connect with certified trainers and motivated members in our supportive community that celebrates every milestone.</p>
                </div>
                <div class="feature-card">
                    <span class="feature-icon">🥗</span>
                    <h3 class="feature-title">Nutrition Guidance</h3>
                    <p class="feature-description">Comprehensive meal planning and nutritional coaching to fuel your workouts and accelerate your results.</p>
                </div>
                <div class="feature-card">
                    <span class="feature-icon">⏰</span>
                    <h3 class="feature-title">Flexible Schedule</h3>
                    <p class="feature-description">Work out anytime, anywhere with our 24/7 gym access and on-demand virtual training sessions.</p>
                </div>
                <div class="feature-card">
                    <span class="feature-icon">🏆</span>
                    <h3 class="feature-title">Proven Results</h3>
                    <p class="feature-description">Join the 98% of our members who achieve their fitness goals within their first 6 months with FitPulse.</p>
                </div>
            </div>
        </div>
    </section>


    <!-- CTA Section -->
    <section class="cta-section" id="join">
        <div class="container">
            <div class="cta-content">
                <h2>Ready to Start Your Transformation?</h2>
                <p>Join FitPulse today and get your first month free. No commitments, just results.</p>
                <a href="{{ route('register') }}" class="btn-primary">Get Started Free</a>
            </div>
        </div>
    </section>
@endsection