<?php

namespace App\Models;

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
