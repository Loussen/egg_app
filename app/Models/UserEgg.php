<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserEgg extends Model
{
    protected $fillable = [
        'user_id',
        'egg_id',
        'current_clicks',
        'is_unlocked',
        'is_broken',
        'broken_at',
    ];

    protected $casts = [
        'is_unlocked' => 'boolean',
        'is_broken' => 'boolean',
        'current_clicks' => 'integer',
        'broken_at' => 'datetime',
    ];

    /**
     * Get the user that owns the egg.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the egg type.
     */
    public function egg(): BelongsTo
    {
        return $this->belongsTo(Egg::class);
    }

    /**
     * Get the clicks for this user egg.
     */
    public function clicks(): HasMany
    {
        return $this->hasMany(EggClick::class);
    }
}
