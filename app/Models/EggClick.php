<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EggClick extends Model
{
    protected $fillable = [
        'user_id',
        'user_egg_id',
        'clicks_count',
    ];

    protected $casts = [
        'clicks_count' => 'integer',
    ];

    /**
     * Get the user that made the clicks.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the user egg that was clicked.
     */
    public function userEgg(): BelongsTo
    {
        return $this->belongsTo(UserEgg::class);
    }
}
