<?php

namespace App\Livewire;

use Illuminate\Contracts\View\Factory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\View\View;
use Livewire\Component;

class Comment extends Component
{
    /**
     * @var Model $commentable
     */
    public Model $commentable;

    /**
     * @var bool $showForm
     */
    public bool $showForm = false;

    /**
     * @var string $content
     */
    public string $content = '';

    /**
     * @return void
     */
    public function toggle(): void
    {
        $this->showForm = ! $this->showForm;
    }

    /**
     * @return void
     */
    public function save(): void
    {
        $this->validate([
            'content' => 'required|string|max:255',
        ]);

        $this->commentable->comments()->create([
            'content' => $this->content,
            'user_id' => 1, // ToDo: Replace with the current userId. Example: auth()->id(),
        ]);

        $this->reset('content', 'showForm');
    }

    /**
     * @return Factory|\Illuminate\Contracts\View\View|View
     */
    public function render(): Factory|\Illuminate\Contracts\View\View|View
    {
        return view('livewire.comment', [
            'comments' => $this->commentable->comments,
        ]);
    }
}
