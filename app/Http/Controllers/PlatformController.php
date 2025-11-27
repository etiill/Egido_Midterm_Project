<?php

namespace App\Http\Controllers;

use App\Models\Platform;
use Illuminate\Http\Request;

class PlatformController extends Controller
{

    public function index()
    {
        // Load platforms along with the count of their associated games
        $platforms = Platform::withCount('games')->orderBy('name')->get();

        $totalPlatforms = $platforms->count();
        $platformsWithGames = $platforms->where('games_count', '>', 0)->count();
        $platformsWithoutGames = $totalPlatforms - $platformsWithGames;
        $averageReleaseYear = (int) round($platforms->avg('release_date'));
        $latestPlatform = $platforms->filter(fn ($platform) => $platform->release_date)->sortByDesc('release_date')->first();

        return view('platforms', [
            'platforms' => $platforms,
            'stats' => [
                'totalPlatforms' => $totalPlatforms,
                'withGames' => $platformsWithGames,
                'withoutGames' => $platformsWithoutGames,
                'averageReleaseYear' => $averageReleaseYear ?: null,
                'latestPlatform' => $latestPlatform,
            ],
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:platforms|max:255',
            'manufacturer' => 'required|max:255',
            'release_date' => 'nullable|integer|min:1970|max:' . date('Y'),
        ]);

        Platform::create($request->all());

        return redirect()->route('platforms.index')->with('success', 'Platform added successfully!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Platform $platform)
    {
        $request->validate([
            // 'name' must be unique, ignoring the current platform's ID
            'name' => 'required|max:255|unique:platforms,name,' . $platform->id,
            'manufacturer' => 'required|max:255',
            'release_date' => 'nullable|integer|min:1970|max:' . date('Y'),
        ]);

        $platform->update($request->all());

        return back()->with('success', 'Platform updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Platform $platform)
    {
        // Due to the onDelete('set null') in the migration,
        // associated games will have their platform_id set to NULL instead of being deleted.
        $platform->delete();

        return back()->with('success', 'Platform deleted successfully! Associated games were unlinked.');
    }
}