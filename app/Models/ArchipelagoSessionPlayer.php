<?php

namespace App\Models;

use App\Support\ElapsedTime;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArchipelagoSessionPlayer extends Model
{
    protected $fillable = [
        'session_id',
        'player_id',
        'game_id',
        'slot',
        'status',
        'finished_at',
    ];

    /**
     * @return Attribute<string|null, never>
     */
    protected function elapsedTime(): Attribute
    {
        return Attribute::get(fn (): ?string => ElapsedTime::format($this->session?->created_at, $this->finished_at));
    }

    /**
     * @return BelongsTo<ArchipelagoPlayerGame, $this>
     */
    public function game(): BelongsTo
    {
        return $this->belongsTo(ArchipelagoPlayerGame::class, 'game_id', 'id');
    }

    /**
     * @return BelongsTo<ArchipelagoPlayer, $this>
     */
    public function player(): BelongsTo
    {
        return $this->belongsTo(ArchipelagoPlayer::class, 'player_id', 'id');
    }

    /**
     * @return BelongsTo<ArchipelagoSession, $this>
     */
    public function session(): BelongsTo
    {
        return $this->belongsTo(ArchipelagoSession::class, 'session_id', 'id');
    }
}
