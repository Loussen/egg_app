<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\EggClick;
use App\Models\UserEgg;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EggController extends Controller
{
    /**
     * Handle egg clicking - accumulate clicks and break egg when threshold is reached.
     */
    public function clickEgg(Request $request)
    {
        $request->validate([
            'user_egg_id' => 'required|exists:user_eggs,id'
        ]);

        $user = Auth::user();
        $userEgg = UserEgg::with('egg')->findOrFail($request->user_egg_id);

        // Verify user owns this egg
        if ($userEgg->user_id !== $user->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Check if egg is already broken
        if ($userEgg->is_broken) {
            return response()->json(['error' => 'Egg is already broken'], 400);
        }

        // Check if egg is unlocked
        if (!$userEgg->is_unlocked) {
            return response()->json(['error' => 'Egg is not unlocked'], 400);
        }

        DB::beginTransaction();
        try {
            // Increment click count
            $userEgg->increment('current_clicks');
            $userEgg->refresh();

            $response = [
                'current_clicks' => $userEgg->current_clicks,
                'required_clicks' => $userEgg->egg->required_clicks,
                'is_broken' => false,
                'coins_earned' => 0,
                'user_coins' => $user->coins
            ];

            // Check if egg should break
            if ($userEgg->current_clicks >= $userEgg->egg->required_clicks) {
                // Break the egg and give coins
                $userEgg->update([
                    'is_broken' => true,
                    'broken_at' => now()
                ]);

                // Add coins to user
                $user->increment('coins', $userEgg->egg->coin_reward);
                $user->refresh();

                // Unlock next egg if available
                $nextEgg = $userEgg->egg->where('unlock_order', '>', $userEgg->egg->unlock_order)
                    ->where('is_active', true)
                    ->orderBy('unlock_order')
                    ->first();

                if ($nextEgg) {
                    $existingUserEgg = UserEgg::where('user_id', $user->id)
                        ->where('egg_id', $nextEgg->id)
                        ->first();

                    if (!$existingUserEgg) {
                        UserEgg::create([
                            'user_id' => $user->id,
                            'egg_id' => $nextEgg->id,
                            'is_unlocked' => !$nextEgg->is_premium, // Auto-unlock non-premium eggs
                        ]);
                    }
                }

                $response['is_broken'] = true;
                $response['coins_earned'] = $userEgg->egg->coin_reward;
                $response['user_coins'] = $user->coins;
                $response['message'] = "Egg broken! You earned {$userEgg->egg->coin_reward} coins!";
            }

            // Record the click
            EggClick::create([
                'user_id' => $user->id,
                'user_egg_id' => $userEgg->id,
                'clicks_count' => 1
            ]);

            DB::commit();

            return response()->json($response);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['error' => 'Something went wrong'], 500);
        }
    }

    /**
     * Get user's current game state.
     */
    public function getGameState()
    {
        $user = Auth::user();
        
        $userEggs = UserEgg::with('egg')
            ->where('user_id', $user->id)
            ->get();

        return response()->json([
            'user_coins' => $user->coins,
            'user_eggs' => $userEggs,
        ]);
    }
}
