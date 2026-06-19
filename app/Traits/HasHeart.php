<?php

namespace App\Traits;

use App\Models\Heart;
use Illuminate\Database\Eloquent\Relations\MorphMany;

trait HasHeart
{
    /**
     * @return MorphMany
     */
    public function hearts(): MorphMany
    {
        return $this->morphMany(Heart::class, 'heartable');
    }

    /**
     * @return bool
     */
    public function isHearted(): bool
    {
        if ($this->relationLoaded('hearts')) {
            return $this->hearts->isNotEmpty();
        }
        return $this->hearts()->where('user_id', auth()->id())->exists();
    }

    /**
     * @return void
     */
    public function heart(): void
    {
        $this->hearts()->create(['user_id' => auth()->id()]);
    }

    /**
     * @return void
     */
    public function unheart(): void
    {
        $this->hearts()->where('user_id', auth()->id())->delete();
    }
}
