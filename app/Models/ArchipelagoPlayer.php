<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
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

    /** @return HasMany<ArchipelagoSessionPlayer, $this> */
    public function sessionPlayers(): HasMany
    {
        return $this->hasMany(ArchipelagoSessionPlayer::class, 'player_id', 'id');
    }
}
