<?php

namespace App\Http\Controllers;

use App\Models\Question;
use Illuminate\Contracts\View\Factory;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * @return Factory|\Illuminate\Contracts\View\View|View
     */
    public function index()
    {
        $questions = Question::with('category', 'user')->latest()->get();

        return view(
            'pages.home',
            [
                'questions' => $questions,
            ]
        );
    }
}
