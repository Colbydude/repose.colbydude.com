<?php

namespace App\Models;

use App\Support\ElapsedTime;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ArchipelagoSession extends Model
{
    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'discord_guild_id',
        'seed',
        'finished_at',
        'started_by',
    ];

    /**
     * @return Attribute<string|null, never>
     */
    protected function elapsedTime(): Attribute
    {
        return Attribute::get(fn (): ?string => ElapsedTime::format($this->created_at, $this->finished_at));
    }

    /**
     * @return BelongsTo<ArchipelagoPlayer, $this>
     */
    public function startedBy(): BelongsTo
    {
        return $this->belongsTo(ArchipelagoPlayer::class, 'started_by', 'id');
    }

    /**
     * @return HasMany<ArchipelagoSessionPlayer, $this>
     */
    public function players(): HasMany
    {
        return $this->hasMany(ArchipelagoSessionPlayer::class, 'session_id', 'id');
    }
}
