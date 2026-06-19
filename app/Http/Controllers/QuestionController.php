<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQuestionRequest;
use App\Http\Requests\UpdateQuestionRequest;
use App\Models\Category;
use App\Models\Question;
use App\Support\QuestionShowLoader;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;


class QuestionController extends Controller
{
    /**
     * @return View
     */
    public function index(): View
    {
        $questions = Question::with([
            'user',
            'category',
        ])->latest()->paginate(10);

        return view('questions.index', [
            'questions' => $questions,
        ]);
    }

    /**
     * @return View
     */
    public function create(): View
    {
        $categories = Category::all();

        return view('questions.create', compact('categories'));
    }

    /**
     * @param StoreQuestionRequest $request
     * @return RedirectResponse
     */
    public function store(StoreQuestionRequest $request): RedirectResponse
    {
        $question = Question::create([
            'user_id' => auth()->id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('question.show', $question);
    }

    /**
     * @param Question $question
     * @return View
     */
    public function edit(Question $question): View
    {
        $categories = Category::all();
        return view('questions.edit', compact('question', 'categories'));
    }

    /**
     * @param UpdateQuestionRequest $request
     * @param Question $question
     * @return RedirectResponse
     */
    public function update(UpdateQuestionRequest $request, Question $question): RedirectResponse
    {
        $question->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('question.show', $question);
    }

    /**
     * @param Question $question
     * @return View
     */
    public function show(Question $question, QuestionShowLoader $loader): View
    {
        $loader->load($question);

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
