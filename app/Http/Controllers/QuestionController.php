<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Contracts\View\View;

class QuestionController extends Controller
{
    /**
     * @param Question $question
     * @return View
     */
    public function show(Question $question): View
    {
        $question->load('answers', 'category', 'user');

        return view('questions.show', compact('question'));
    }
}
