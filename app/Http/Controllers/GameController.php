<?php

namespace App\Http\Controllers;

use App\Models\Egg;
use App\Models\UserEgg;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class GameController extends Controller
{
    /**
     * Show the main game interface.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get all available eggs
        $eggs = Egg::where('is_active', true)
            ->orderBy('unlock_order')
            ->get();

        // Get user's current eggs
        $userEggs = UserEgg::with('egg')
            ->where('user_id', $user->id)
            ->get()
            ->keyBy('egg_id');

        // Ensure user has the first egg unlocked
        $firstEgg = $eggs->first();
        if ($firstEgg && !$userEggs->has($firstEgg->id)) {
            UserEgg::create([
                'user_id' => $user->id,
                'egg_id' => $firstEgg->id,
                'is_unlocked' => true,
            ]);
            $userEggs = UserEgg::with('egg')
                ->where('user_id', $user->id)
                ->get()
                ->keyBy('egg_id');
        }

        return view('game.index', compact('eggs', 'userEggs', 'user'));
    }

    /**
     * Unlock a premium egg by watching an ad.
     */
    public function unlockEgg(Request $request)
    {
        $request->validate([
            'egg_id' => 'required|exists:eggs,id'
        ]);

        $user = Auth::user();
        $egg = Egg::findOrFail($request->egg_id);

        // Check if egg is premium
        if (!$egg->is_premium) {
            return response()->json(['error' => 'This egg is not premium'], 400);
        }

        // Check if user already has this egg
        $userEgg = UserEgg::where('user_id', $user->id)
            ->where('egg_id', $egg->id)
            ->first();

        if ($userEgg) {
            return response()->json(['error' => 'Egg already unlocked'], 400);
        }

        // Create user egg (unlocked)
        $userEgg = UserEgg::create([
            'user_id' => $user->id,
            'egg_id' => $egg->id,
            'is_unlocked' => true,
        ]);

        return response()->json([
            'message' => 'Egg unlocked successfully',
            'user_egg' => $userEgg->load('egg')
        ]);
    }
}
