<?php

namespace App\Livewire;

use Illuminate\Contracts\View\Factory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\View\View;
use Livewire\Component;

class Heart extends Component
{
    /**
     * @var Model $model
     */
    public Model $model;

    /**
     * @return void
     */
    public function toggle(): void
    {
        if ($this->model->isHearted()) {
            $this->model->unheart();
        } else {
            $this->model->heart();
        }
    }

    /**
     * @return Factory|\Illuminate\Contracts\View\View|View
     */
    public function render(): Factory|\Illuminate\Contracts\View\View|View
    {
        return view('livewire.heart');
    }
}
