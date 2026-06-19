<?php

namespace App\Policies;

use App\Models\Question;
use App\Models\User;

class QuestionPolicy
{
    /**
     * @param User $user
     * @param Question $question
     * @return bool
     */
    public function delete(User $user, Question $question): bool
    {
        return $user->id === $question->user_id;
    }

    /**
     * @param User $user
     * @param Question $question
     * @return bool
     */
    public function edit(User $user, Question $question): bool
    {
        $isOwner = $user->id === $question->user_id;
        $isEmpty = $question->answers()->count() === 0 && $question->comments()->count() === 0;

        return $isOwner && $isEmpty;
    }
}
