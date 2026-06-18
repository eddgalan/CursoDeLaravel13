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
        return $this->hearts()->where('user_id', 1)->exists();  // ToDo: Remove this user_id hardcode
    }

    /**
     * @return void
     */
    public function heart(): void
    {
        $this->hearts()->create(['user_id' => 1]);      // ToDo: Remove this user_id hardcode
    }

    /**
     * @return void
     */
    public function unheart(): void
    {
        $this->hearts()->where('user_id', 1)->delete();      // ToDo: Remove this user_id hardcode
    }
}
