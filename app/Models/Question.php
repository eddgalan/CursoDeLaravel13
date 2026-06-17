<?php

namespace App\Models;

use Database\Factories\QuestionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Question extends Model
{
    /** @use HasFactory<QuestionFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
    ];

    /**
     * @return BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return HasMany
     */
    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class);
    }

    /**
     * @return MorphMany
     */
    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }

    public function hearts(): MorphMany
    {
        return $this->morphMany(Heart::class, 'heartable');
    }

    public function isHearted(): bool
    {
        return $this->hearts()->where('user_id', 1)->exists();  // ToDo: Remove this user_id hardcode
    }

    public function heart(): void
    {
        $this->hearts()->create(['user_id' => 1]);      //ToDo: Remove this user_id hardcode
    }

    public function unheart(): void
    {
        $this->hearts()->where('user_id', 1)->delete();      //ToDo: Remove this user_id hardcode
    }
}
