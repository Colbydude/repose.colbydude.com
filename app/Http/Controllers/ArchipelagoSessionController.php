<?php

namespace App\Http\Controllers;

use App\Models\ArchipelagoSession;
use App\Models\ArchipelagoSessionPlayer;
use Carbon\Carbon;
use Inertia\Inertia;
use Inertia\Response;

class ArchipelagoSessionController extends Controller
{
    public function show(ArchipelagoSession $session): Response
    {
        $session->load('startedBy');
        $slots = $session->players()
            ->chaperone('session')
            ->with(['player.user', 'game.game'])
            ->orderByRaw('CASE WHEN finished_at IS NULL THEN 1 ELSE 0 END')
            ->orderBy('finished_at')
            ->orderByRaw('CASE WHEN created_at IS NULL THEN 1 ELSE 0 END')
            ->orderBy('created_at')
            ->orderByDesc('id')
            ->get();

        return Inertia::render('archipelago/sessions/Show', [
            'session' => [
                'id' => $session->id,
                'season' => $session->season,
                'createdAt' => $session->created_at?->toISOString(),
                'finishedAt' => $session->finished_at ? Carbon::parse($session->finished_at)->toISOString() : null,
                'elapsedTime' => $session->elapsed_time,
                'startedBy' => $session->startedBy ? [
                    'id' => $session->startedBy->id,
                    'name' => $session->startedBy->discord_username,
                ] : null,
            ],
            'playerCount' => $slots->pluck('player_id')->unique()->count(),
            'gameCount' => $slots->pluck('game.game_id')->unique()->count(),
            'finishedCount' => $slots->filter(fn (ArchipelagoSessionPlayer $slot) => $slot->finished_at !== null
                && ! in_array(strtolower(trim($slot->status)), ['release', 'released'], true))->count(),
            'slots' => $slots->map(fn (ArchipelagoSessionPlayer $slot) => [
                'id' => $slot->id,
                'name' => $slot->slot,
                'status' => $slot->status,
                'finishedAt' => $slot->finished_at ? Carbon::parse($slot->finished_at)->toISOString() : null,
                'elapsedTime' => $slot->elapsed_time,
                'player' => [
                    'id' => $slot->player->id,
                    'name' => $slot->player->discord_username,
                    'avatar' => $slot->player->user?->avatar,
                ],
                'game' => [
                    'id' => $slot->game->game->id,
                    'name' => $slot->game->game->official_name ?: $slot->game->name,
                    'boxartUrl' => $slot->game->game->boxart_url,
                ],
            ]),
        ]);
    }
}
