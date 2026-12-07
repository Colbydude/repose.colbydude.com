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
        Schema::table('archipelago_player_games', function (Blueprint $table) {
            $table->integer('season')->after('id')->nullable();
        });

        Schema::table('archipelago_sessions', function (Blueprint $table) {
            $table->integer('season')->after('id')->nullable();
        });

        Schema::table('archipelago_session_players', function (Blueprint $table) {
            $table->integer('season')->after('id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('archipelago_player_games', function (Blueprint $table) {
            $table->dropColumn('season');
        });

        Schema::table('archipelago_sessions', function (Blueprint $table) {
            $table->dropColumn('season');
        });

        Schema::table('archipelago_session_players', function (Blueprint $table) {
            $table->dropColumn('season');
        });
    }
};
