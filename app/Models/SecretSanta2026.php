<?php

namespace App\Models;

use Database\Factories\SecretSanta2026Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SecretSanta2026 extends Model
{
    /** @use HasFactory<SecretSanta2026Factory> */
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'secret_santa_2026';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'email',
        'address',
        'message',
    ];

    /**
     * Get the secret santa record associated with match.
     *
     * @return BelongsTo<SecretSanta2026, $this>
     */
    public function match(): BelongsTo
    {
        return $this->belongsTo(SecretSanta2026::class, 'match_id');
    }

    /**
     * Get the user record associated with the secret santa.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
