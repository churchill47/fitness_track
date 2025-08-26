<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Post;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Post::create([
            'title' => 'The Importance of a Good Warm-Up',
            'content' => 'A good warm-up is crucial for preparing your body for exercise. It helps to increase blood flow to your muscles, which can help to prevent injuries.',
            'author' => 'John Doe',
        ]);

        Post::create([
            'title' => 'The Benefits of a Healthy Diet',
            'content' => 'A healthy diet is essential for good health. It can help you to maintain a healthy weight, reduce your risk of chronic diseases, and improve your overall well-being.',
            'author' => 'Jane Smith',
        ]);

        Post::create([
            'title' => 'The Top 5 Exercises for Building Muscle',
            'content' => 'If you are looking to build muscle, there are a few key exercises that you should be doing. These exercises include squats, deadlifts, bench presses, pull-ups, and overhead presses.',
            'author' => 'Mike Johnson',
        ]);
    }
}
