<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AnswerController extends Controller
{
    /**
     * @param Request $request
     * @param Question $question
     * @return RedirectResponse
     */
    public function store(Request $request, Question $question): RedirectResponse
    {
        $request->validate([
            'content' => 'required|string|max:1900',
        ]);

        $question->answers()->create([
            'content' => $request->content,
            'user_id' => 1, //ToDo: Replace this hardcore with the current userId. Example: auth()->id(),
        ]);

        return back();
    }
}
