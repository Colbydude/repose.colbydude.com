<?php

namespace App\Http\Controllers;

use App\Models\ArchipelagoGame;
use App\Models\ArchipelagoPlayer;
use App\Models\ArchipelagoSession;
use App\Models\ArchipelagoSessionPlayer;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Inertia\Inertia;
use Inertia\Response;

class ArchipelagoGameController extends Controller
{
    public function index(): Response
    {
        return $this->renderIndex(ArchipelagoGame::query());
    }

    public function playerIndex(ArchipelagoPlayer $player): Response
    {
        return $this->renderIndex($player->playedGames(), $player);
    }

    public function show(ArchipelagoGame $game): Response
    {
        $matchingSlots = fn ($query) => $query->whereHas('game', fn ($query) => $query->where('game_id', $game->id));

        $sessions = ArchipelagoSession::query()
            ->whereHas('players', $matchingSlots)
            ->with(['players' => fn ($query) => $matchingSlots($query->chaperone('session'))->with('player.user')])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $activity = ArchipelagoSessionPlayer::query()
            ->join('archipelago_player_games', 'archipelago_player_games.id', '=', 'archipelago_session_players.game_id')
            ->join('archipelago_sessions', 'archipelago_sessions.id', '=', 'archipelago_session_players.session_id')
            ->where('archipelago_player_games.game_id', $game->id)
            ->select('archipelago_session_players.player_id')
            ->selectRaw('COUNT(DISTINCT archipelago_sessions.id) as session_count')
            ->selectRaw('MAX(archipelago_sessions.created_at) as last_played_at')
            ->groupBy('archipelago_session_players.player_id');

        $players = ArchipelagoPlayer::query()
            ->joinSub($activity->getQuery(), 'activity', 'activity.player_id', '=', 'archipelago_players.id')
            ->select('archipelago_players.*', 'activity.session_count')
            ->with('user');

        $playerCount = (clone $players)->count('archipelago_players.id');
        $topPlayers = $players
            ->orderByDesc('activity.session_count')
            ->orderByDesc('activity.last_played_at')
            ->orderBy('archipelago_players.id')
            ->limit(10)
            ->get();

        return Inertia::render('archipelago/games/Show', [
            'game' => [
                'id' => $game->id,
                'name' => $game->official_name ?: $game->archipelago_name,
                'boxartUrl' => $game->boxart_url,
                'logoUrl' => $game->logo_url,
            ],
            'playerCount' => $playerCount,
            'sessions' => $sessions->map(fn (ArchipelagoSession $session) => [
                'id' => $session->id,
                'season' => $session->season,
                'startedAt' => $session->created_at?->toISOString(),
                'finished' => $session->finished_at !== null,
                'slots' => $session->players->map(fn (ArchipelagoSessionPlayer $slot) => [
                    'id' => $slot->id,
                    'name' => $slot->slot,
                    'status' => $slot->status,
                    'playerId' => $slot->player->id,
                    'playerName' => $slot->player->discord_username,
                    'playerAvatar' => $slot->player->user?->avatar,
                    'finishedAt' => $slot->finished_at ? Carbon::parse($slot->finished_at)->toISOString() : null,
                    'elapsedTime' => $slot->elapsed_time,
                ]),
            ]),
            'topPlayers' => $topPlayers->map(fn (ArchipelagoPlayer $player) => [
                'id' => $player->id,
                'name' => $player->discord_username,
                'avatar' => $player->user?->avatar,
                'sessionCount' => (int) $player->getAttribute('session_count'),
            ]),
        ]);
    }

    /**
     * @param  Builder<ArchipelagoGame>  $games
     */
    private function renderIndex(Builder $games, ?ArchipelagoPlayer $player = null): Response
    {
        return Inertia::render('archipelago/games/Index', [
            'player' => $player ? ['id' => $player->id, 'name' => $player->discord_username] : null,
            'games' => $games
                ->orderByRaw("COALESCE(NULLIF(archipelago_games.official_name, ''), archipelago_games.archipelago_name)")
                ->orderBy('archipelago_games.id')
                ->get()
                ->map(fn (ArchipelagoGame $game) => [
                    'id' => $game->id,
                    'name' => $game->official_name ?: $game->archipelago_name,
                    'boxartUrl' => $game->boxart_url,
                ]),
        ]);
    }
}
