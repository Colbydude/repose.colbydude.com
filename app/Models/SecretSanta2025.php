<?php

namespace App\Models;

use Database\Factories\SecretSanta2025Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SecretSanta2025 extends Model
{
    /** @use HasFactory<SecretSanta2025Factory> */
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'secret_santa_2025';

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
     * @return BelongsTo<SecretSanta2025, $this>
     */
    public function match(): BelongsTo
    {
        return $this->belongsTo(SecretSanta2025::class, 'match_id');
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
