<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArchipelagoPlayerGame extends Model
{
    protected $fillable = [
        'player_id',
        'name',
        'completions',
        'releases',
    ];

    /**
     * @return BelongsTo<ArchipelagoPlayer, $this>
     */
    public function player(): BelongsTo
    {
        return $this->belongsTo(ArchipelagoPlayer::class, 'player_id', 'id');
    }
}
