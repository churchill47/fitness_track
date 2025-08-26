<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Faq;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Faq::create([
            'question' => 'What are your opening hours?',
            'answer' => 'We are open from 6am to 10pm on weekdays, and from 8am to 8pm on weekends.',
        ]);

        Faq::create([
            'question' => 'Do you offer personal training?',
            'answer' => 'Yes, we have a team of certified personal trainers who can help you to achieve your fitness goals.',
        ]);

        Faq::create([
            'question' => 'What classes do you offer?',
            'answer' => 'We offer a wide variety of classes, including yoga, Pilates, Zumba, and HIIT.',
        ]);
    }
}
