<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Heart extends Model
{
    /**
     * @var string[]
     */
    protected $fillable = [
        'user_id',
    ];
}
