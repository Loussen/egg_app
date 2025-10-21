<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Egg extends Model
{
    protected $fillable = [
        'name',
        'description',
        'image_url',
        'required_clicks',
        'coin_reward',
        'is_premium',
        'unlock_order',
        'is_active',
    ];

    protected $casts = [
        'is_premium' => 'boolean',
        'is_active' => 'boolean',
        'required_clicks' => 'integer',
        'coin_reward' => 'integer',
        'unlock_order' => 'integer',
    ];

    /**
     * Get the user eggs for this egg type.
     */
    public function userEggs(): HasMany
    {
        return $this->hasMany(UserEgg::class);
    }
}
