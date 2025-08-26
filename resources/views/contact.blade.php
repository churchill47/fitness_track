@extends('layouts.app')

@section('title', 'Contact Us - FitPulse')

@section('content')
<section class="features">
    <div class="container">
        <h2 class="section-title">Contact Us</h2>
        <div class="features-grid">
            <div class="feature-card" style="width: 100%; max-width: 600px; margin: 0 auto;">
                @if(session('success'))
                    <div style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; border-radius: 5px; margin-bottom: 15px;">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}">
                    @csrf

                    <div style="margin-bottom: 15px;">
                        <label for="name" style="display: block; margin-bottom: 5px; font-weight: bold;">Full Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ccc; background-color: rgba(255,255,255,0.1); color: white;">
                        @error('name')
                            <span style="color: #dc3545; font-size: 0.875em;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label for="email" style="display: block; margin-bottom: 5px; font-weight: bold;">Email Address</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ccc; background-color: rgba(255,255,255,0.1); color: white;">
                        @error('email')
                            <span style="color: #dc3545; font-size: 0.875em;">{{ $message }}</span>
                        @enderror
                    </div>

                    <div style="margin-bottom: 15px;">
                        <label for="message" style="display: block; margin-bottom: 5px; font-weight: bold;">Message</label>
                        <textarea id="message" name="message" required style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ccc; background-color: rgba(255,255,255,0.1); color: white;" rows="5">{{ old('message') }}</textarea>
                        @error('message')
                            <span style="color: #dc3545; font-size: 0.875em;">{{ $message }}</span>
                        @enderror
                    </div>

                    <button type="submit" class="btn-primary" style="border: none; cursor: pointer;">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection