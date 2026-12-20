<?php

namespace App\Http\Controllers;

use App\Models\ArchipelagoGame;
use App\Models\ArchipelagoPlayer;
use App\Models\ArchipelagoSession;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ArchipelagoProfileController extends Controller
{
    /**
     * Redirect to the user's own Archipelago Player Profile.
     */
    public function mine(Request $request): RedirectResponse|Response
    {
        $player = ArchipelagoPlayer::where('discord_id', $request->user()->discord_id)->first();

        if (! $player) {
            return Inertia::render('archipelago/players/NotFound');
        }

        return to_route('archipelago.players.show', $player);
    }

    /**
     * Show the given player's Archipelago Player Profile.
     */
    public function show(ArchipelagoPlayer $player): Response
    {
        $recentSessions = $player->sessions()
            ->distinct()
            ->with(['players' => fn ($query) => $query->chaperone('session')->where('player_id', $player->id)->with('game.game')])
            ->orderByDesc('archipelago_sessions.created_at')
            ->orderByDesc('archipelago_sessions.id')
            ->limit(5)
            ->get();

        $games = $player->playedGames();

        $recentGames = (clone $games)
            ->orderByDesc('activity.last_played_at')
            ->orderBy('archipelago_games.id')
            ->limit(5)
            ->get();

        $topGames = (clone $games)
            ->orderByDesc('activity.session_count')
            ->orderByDesc('activity.last_played_at')
            ->orderBy('archipelago_games.id')
            ->limit(3)
            ->get();

        return Inertia::render('archipelago/players/Show', [
            'player' => [
                'id' => $player->id,
                'name' => $player->discord_username,
                'avatar' => $player->user?->avatar,
            ],
            'sessionCount' => $player->sessions()->distinct()->count('archipelago_sessions.id'),
            'gameCount' => (clone $games)->count('archipelago_games.id'),
            'sessions' => $recentSessions->map(fn (ArchipelagoSession $session) => [
                'id' => $session->id,
                'season' => $session->season,
                'startedAt' => $session->created_at?->toISOString(),
                'finished' => $session->finished_at !== null,
                'slots' => $session->players->map(fn ($slot) => [
                    'id' => $slot->id,
                    'name' => $slot->slot,
                    'status' => $slot->status,
                    'gameId' => $slot->game->game->id,
                    'game' => $slot->game->game->official_name ?: $slot->game->name,
                    'boxartUrl' => $slot->game->game->boxart_url,
                    'finishedAt' => $slot->finished_at ? Carbon::parse($slot->finished_at)->toISOString() : null,
                    'elapsedTime' => $slot->elapsed_time,
                ]),
            ]),
            'games' => $recentGames->map(fn (ArchipelagoGame $game) => [
                'id' => $game->id,
                'name' => $game->official_name ?: $game->archipelago_name,
                'boxartUrl' => $game->boxart_url,
                'lastPlayedAt' => $game->getAttribute('last_played_at')
                    ? Carbon::parse($game->getAttribute('last_played_at'))->toISOString()
                    : null,
            ]),
            'topGames' => $topGames->map(fn (ArchipelagoGame $game) => [
                'id' => $game->id,
                'name' => $game->official_name ?: $game->archipelago_name,
                'boxartUrl' => $game->boxart_url,
                'sessionCount' => (int) $game->getAttribute('session_count'),
            ]),
        ]);
    }
}
