<?php

namespace App\Models;

use Database\Factories\CommentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Comment extends Model
{
    /** @use HasFactory<CommentFactory> */
    use HasFactory;

    /**
     * @var string[]
     */
    protected $fillable = [
        'content',
        'user_id',
    ];

    /**
     * @return BelongsTo
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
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
