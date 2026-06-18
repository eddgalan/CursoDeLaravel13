<?php

namespace App\Models;

use App\Traits\HasHeart;
use Database\Factories\QuestionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Question extends Model
{
    /** @use HasFactory<QuestionFactory> */
    use HasFactory, HasHeart;

    /**
     * @var string[]
     */
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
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

    /**
     * @return void
     */
    protected static function booted(): void
    {
        static::deleting(function (Question $question) {
            $question->hearts()->delete();

            $question->comments()->get()->each(function (Comment $comment) {
                $comment->hearts()->delete();
                $comment->delete();
            });

            $question->answers()->get()->each(function (Answer $answer) {
                $answer->hearts()->delete();
                $answer->comments()->get()->each(function (Comment $comment) {
                    $comment->hearts()->delete();
                    $comment->delete();
                });
            });
        });
    }
}
