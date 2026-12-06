<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('archipelago_players', function (Blueprint $table) {
            $table->id();
            $table->string('discord_id');
            $table->string('discord_username');
            $table->timestamps();
        });

        Schema::create('archipelago_player_games', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id');
            $table->string('name');
            $table->integer('completions');
            $table->integer('releases');
            $table->timestamps();

            $table->foreign('player_id')->references('id')->on('archipelago_players');
        });

        Schema::create('archipelago_sessions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('discord_guild_id');
            $table->string('seed');
            $table->timestamps();
            $table->timestamp('finished_at')->nullable();
            $table->foreignId('started_by');
        });

        Schema::create('archipelago_session_players', function (Blueprint $table) {
            $table->id();
            $table->uuid('session_id');
            $table->foreignId('player_id');
            $table->foreignId('game_id');
            $table->string('slot');
            $table->string('status');
            $table->timestamps();
            $table->timestamp('finished_at')->nullable();

            $table->foreign('session_id')->references('id')->on('archipelago_sessions');
            $table->foreign('player_id')->references('id')->on('archipelago_players');
            $table->foreign('game_id')->references('id')->on('archipelago_player_games');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('archipelago_players');
        Schema::dropIfExists('archipelago_player_games');
        Schema::dropIfExists('archipelago_sessions');
        Schema::dropIfExists('archipelago_session_players');
    }
};
