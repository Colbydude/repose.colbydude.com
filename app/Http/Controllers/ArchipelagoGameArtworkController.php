<?php

namespace App\Http\Controllers;

use App\Models\ArchipelagoGame;
use App\Services\SteamGridDBAPIService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class ArchipelagoGameArtworkController extends Controller
{
    public function edit(ArchipelagoGame $game): Response
    {
        return Inertia::render('archipelago/games/Artwork', [
            'game' => [
                'id' => $game->id,
                'name' => $game->official_name ?: $game->archipelago_name,
                'associated' => $game->steamgrid_id !== null && $game->steamgrid_id !== '',
                'overrides' => [
                    'boxart' => $game->boxart_override_id,
                    'logo' => $game->logo_override_id,
                    'icon' => $game->icon_override_id,
                ],
            ],
        ]);
    }

    public function results(Request $request, ArchipelagoGame $game, SteamGridDBAPIService $steamGridDB): JsonResponse
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in(['boxart', 'logo', 'icon'])],
            'page' => ['required', 'integer', 'min:0'],
        ]);

        abort_unless($game->steamgrid_id !== null && $game->steamgrid_id !== '', 422, 'This game has no SteamGridDB association.');

        $artwork = $steamGridDB->getArtwork($game->steamgrid_id, $validated['type'], (int) $validated['page']);

        return response()->json([
            'results' => $artwork->map(fn (array $item) => [
                'id' => (int) $item['id'],
                'url' => $item['thumb'] ?? $item['url'],
            ])->values(),
            'hasMore' => $artwork->count() === 50,
        ]);
    }

    public function update(Request $request, ArchipelagoGame $game): RedirectResponse
    {
        $validated = $request->validate([
            'type' => ['required', Rule::in(['boxart', 'logo', 'icon'])],
            'artwork_id' => ['present', 'nullable', 'integer', 'min:1'],
            'page' => ['required', 'integer', 'min:0'],
        ]);

        abort_unless($game->steamgrid_id !== null && $game->steamgrid_id !== '', 422, 'This game has no SteamGridDB association.');

        $type = $validated['type'];
        $artworkId = $validated['artwork_id'];

        if ($artworkId !== null) {
            $steamGridDB = app(SteamGridDBAPIService::class);
            $artwork = $steamGridDB->getArtwork($game->steamgrid_id, $type, (int) $validated['page'])
                ->first(fn (array $item) => (string) $item['id'] === (string) $artworkId);

            if ($artwork === null) {
                throw ValidationException::withMessages(['artwork_id' => 'This artwork is not available for this game.']);
            }

            $steamGridDB->downloadImage($artwork['url'], $game->artworkOverridePath($type, (int) $artworkId));
        }

        $game->setAttribute("{$type}_override_id", $artworkId);
        $game->save();

        return to_route('archipelago.games.artwork.edit', $game)
            ->with('status', ucfirst($type).' artwork updated.');
    }
}
