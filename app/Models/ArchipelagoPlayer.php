<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ArchipelagoPlayer extends Model
{
    protected $fillable = [
        'discord_id',
        'discord_username',
    ];

    /**
     * @return HasMany<ArchipelagoPlayerGame, $this>
     */
    public function games(): HasMany
    {
        return $this->hasMany(ArchipelagoPlayerGame::class, 'player_id', 'id');
    }

    /**
     * @return Builder<ArchipelagoGame>
     */
    public function playedGames(): Builder
    {
        $activity = $this->sessionPlayers()
            ->join('archipelago_sessions', 'archipelago_sessions.id', '=', 'archipelago_session_players.session_id')
            ->join('archipelago_player_games', 'archipelago_player_games.id', '=', 'archipelago_session_players.game_id')
            ->select('archipelago_player_games.game_id')
            ->selectRaw('MAX(archipelago_sessions.created_at) as last_played_at')
            ->selectRaw('COUNT(DISTINCT archipelago_sessions.id) as session_count')
            ->groupBy('archipelago_player_games.game_id');

        return ArchipelagoGame::query()
            ->joinSub($activity->getQuery(), 'activity', 'activity.game_id', '=', 'archipelago_games.id')
            ->select('archipelago_games.*', 'activity.last_played_at', 'activity.session_count');
    }

    /**
     * @return HasMany<ArchipelagoSessionPlayer, $this>
     */
    public function sessionPlayers(): HasMany
    {
        return $this->hasMany(ArchipelagoSessionPlayer::class, 'player_id', 'id');
    }

    /**
     * @return BelongsToMany<ArchipelagoSession, $this>
     */
    public function sessions(): BelongsToMany
    {
        return $this->belongsToMany(
            ArchipelagoSession::class,
            'archipelago_session_players',
            'player_id',
            'session_id',
        );
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'discord_id', 'discord_id');
    }
}
