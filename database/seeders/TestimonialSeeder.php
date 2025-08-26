<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Testimonial;

class TestimonialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Testimonial::create([
            'author' => 'Sarah Johnson',
            'content' => 'The trainers at this gym are amazing! They are so knowledgeable and supportive. I have never felt stronger or more confident.',
        ]);

        Testimonial::create([
            'author' => 'David Lee',
            'content' => 'I love the variety of classes offered at this gym. There is something for everyone, from yoga to HIIT. I am never bored with my workouts.',
        ]);

        Testimonial::create([
            'author' => 'Emily Chen',
            'content' => 'This gym has a great community feel. Everyone is so friendly and encouraging. I have made so many new friends here.',
        ]);
    }
}
