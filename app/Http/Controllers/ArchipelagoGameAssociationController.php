<?php

namespace App\Http\Controllers;

use App\Models\ArchipelagoGame;
use App\Services\SteamGridDBAPIService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ArchipelagoGameAssociationController extends Controller
{
    /**
     * Perform the association after selecting a game from SteamGridDB.
     */
    public function associate(Request $request, ArchipelagoGame $game, SteamGridDBAPIService $steamGridDB): RedirectResponse
    {
        $validated = $request->validate([
            'steamgrid_id' => ['required', 'integer', 'min:1'],
            'official_name' => ['required', 'string', 'max:255'],
        ]);

        $steamGridDB->downloadImagesForGame((string) $validated['steamgrid_id']);

        $game->steamgrid_id = (string) $validated['steamgrid_id'];
        $game->official_name = $validated['official_name'];
        $game->save();

        return to_route('archipelago.games.associate')
            ->with('status', "{$game->archipelago_name} was associated with {$game->official_name}.");
    }

    /**
     * Show the matching landing page.
     */
    public function index(): Response
    {
        $games = ArchipelagoGame::whereNull('steamgrid_id')
            ->orderBy('archipelago_name')
            ->get(['id', 'archipelago_name'])
            ->map(fn (ArchipelagoGame $game) => [
                'id' => $game->id,
                'name' => $game->archipelago_name,
            ]);

        return Inertia::render('archipelago/games/Associate', [
            'games' => $games,
        ]);
    }

    /**
     * Search the SteamGridDB API with the given query.
     */
    public function search(Request $request, SteamGridDBAPIService $steamGridDB): JsonResponse
    {
        $validated = $request->validate([
            'query' => ['required', 'string', 'max:255'],
        ]);

        $results = $steamGridDB->searchGame($validated['query'])
            ->map(function (array $result) use ($steamGridDB) {
                $grids = $steamGridDB->getGrids((string) $result['id'], ['dimensions' => '600x900']);
                $boxart = $grids->first();

                return [
                    'id' => (string) $result['id'],
                    'name' => $result['name'],
                    'boxartUrl' => $boxart['thumb'] ?? $boxart['url'] ?? null,
                ];
            })
            ->values();

        return response()->json(['results' => $results]);
    }
}
