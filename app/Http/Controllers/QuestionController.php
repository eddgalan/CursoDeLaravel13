<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class QuestionController extends Controller
{
    public function show(Question $question): View
    {
        $question->load('answers', 'category', 'user');

        return view('questions.show', compact('question'));
    }

    /**
     * @param Question $question
     * @return RedirectResponse
     */
    public function destroy(Question $question): RedirectResponse
    {
        $question->delete();

        return redirect()->route('home');
    }
}
