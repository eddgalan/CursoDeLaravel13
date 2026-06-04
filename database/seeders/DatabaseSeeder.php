<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Question;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory(10)->create();

        User::factory(1)->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $categories = Category::factory(5)->create();

        $questions = Question::factory(20)->create([
            'category_id' => fn () => Category::all()->random(), // $categories->random()->id
            'user_id' => fn () => User::all()->random(),         // User::inRandomOrder()->first()->id
        ]);

        $answers = Answer::factory(30)->create([
            'question_id' => fn () => $questions->random()->id,
            'user_id' => fn () => User::all()->random(),
        ]);

        Comment::factory(100)->create([
            'user_id' => fn () => User::all()->random(),
            'commentable_id' => fn () => $answers->random()->id,
            'commentable_type' => fn () => Answer::class,
        ]);

        Comment::factory(100)->create([
            'user_id' => fn () => User::all()->random(),
            'commentable_id' => fn () => $questions->random()->id,
            'commentable_type' => fn () => Question::class,
        ]);

    }
}
