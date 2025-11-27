<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Platform;
use Illuminate\Http\Request;

class GameController extends Controller
{


    /**
     * Display the Dashboard (Primary Management Page).
     */
    public function index()
    {
        // Eager load the related platform for the games table, and get counts for cards
        $games = Game::with('platform')->latest()->get();
        $platforms = Platform::all();
        $totalGames = Game::count();
        $totalPlatforms = Platform::count();
        $gamesOnPlatformCount = Game::whereNotNull('platform_id')->count();
        $gamesOnPlatformRate = $totalGames > 0 ? round(($gamesOnPlatformCount / $totalGames) * 100) : 0;

        return view('dashboard', compact(
            'games',
            'platforms',
            'totalGames',
            'totalPlatforms',
            'gamesOnPlatformRate'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|unique:games|max:255',
            'developer' => 'required|max:255',
            'release_date' => 'required|integer|min:1970|max:' . date('Y'),
            'genre' => 'nullable|string|max:100',
            'platform_id' => 'nullable|exists:platforms,id',
        ]);

        Game::create($request->all());

        return redirect()->route('dashboard')->with('success', 'Game added successfully!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Game $game)
    {
        $request->validate([
            // 'title' must be unique, ignoring the current game's ID
            'title' => 'required|max:255|unique:games,title,' . $game->id,
            'developer' => 'required|max:255',
            'release_date' => 'required|integer|min:1970|max:' . date('Y'),
            'genre' => 'nullable|string|max:100',
            'platform_id' => 'nullable|exists:platforms,id',
        ]);

        $game->update($request->all());

        return back()->with('success', 'Game updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Game $game)
    {
        $game->delete();

        return back()->with('success', 'Game deleted successfully!');
    }
}