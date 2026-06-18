<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Question;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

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

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
        ]);

        $question = Question::create([
            'user_id' => 1,     // ToDo: Remove this user_id hardcode
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
        ]);

        return redirect()->route('question.show', $question);
    }

    public function show(Question $question): View
    {
        $userId = 1;        // ToDo: Remove this userId hardcode
        $question->load([
            'user',
            'category',
            'answers' => fn ($query) => $query->with([
                'user',
                'hearts' => fn ($query) => $query->where('user_id', $userId),
                'comments' => fn ($query) => $query->with([
                    'user',
                    'hearts' => fn ($query) => $query->where('user_id', $userId),
                ]),
            ]),
            'comments' => fn ($query) => $query->with([
                'user',
                'hearts' => fn ($query) => $query->where('user_id', $userId),
            ]),
            'hearts' => fn ($query) => $query->where('user_id', $userId),
        ]);

        return view('questions.show', compact('question'));
    }

    public function destroy(Question $question): RedirectResponse
    {
        $question->delete();

        return redirect()->route('home');
    }
}
