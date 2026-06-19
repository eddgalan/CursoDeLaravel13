<?php

use App\Http\Controllers\AnswerController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\QuestionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'index'])->name('home');

Route::get('questions', [QuestionController::class, 'index'])->name('question.index');
Route::get('questions/create', [QuestionController::class, 'create'])->name('question.create')->middleware('auth');
Route::post('questions', [QuestionController::class, 'store'])->name('question.store')->middleware('auth');
Route::get('questions/{question}', [QuestionController::class, 'show'])->name('question.show');
Route::get('questions/{question}/edit', [QuestionController::class, 'edit'])->name('question.edit')->middleware('auth');
Route::put('questions/{question}', [QuestionController::class, 'update'])->name('question.update')
    ->middleware('auth', 'can:edit,question');
Route::delete('questions/{question}', [QuestionController::class, 'destroy'])->name('question.destroy')
    ->middleware('auth', 'can:delete,question');

Route::post('answers/{question}', [AnswerController::class, 'store'])->name('answer.store')->middleware('auth');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
