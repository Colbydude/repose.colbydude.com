<?php

use App\Models\ArchipelagoGame;
use App\Models\ArchipelagoPlayerGame;
use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Create schema.
        Schema::create('archipelago_games', function (Blueprint $table) {
            $table->id();
            $table->string('archipelago_name');
            $table->string('official_name')->nullable();
            $table->string('steamgrid_id')->nullable();
            $table->integer('boxart_override_id')->nullable();
            $table->integer('logo_override_id')->nullable();
            $table->integer('icon_override_id')->nullable();
            $table->timestamps();
        });

        Schema::table('archipelago_player_games', function (Blueprint $table) {
            $table->foreignId('game_id')->after('player_id');
        });

        // Populate existing games.
        $now = Carbon::now();
        $games = ArchipelagoPlayerGame::query()->distinct()->pluck('name')->map(function ($name) use ($now) {
            return ['archipelago_name' => $name, 'created_at' => $now, 'updated_at' => $now];
        });

        if ($games->count() > 0) {
            ArchipelagoGame::insert($games->toArray());

            // Backport new IDs.
            DB::table('archipelago_player_games')
                ->join('archipelago_games', 'archipelago_player_games.name', '=', 'archipelago_games.archipelago_name')
                ->update([
                    'archipelago_player_games.game_id' => DB::raw('archipelago_games.id'),
                ]);
        }

        // Add foreign key.
        Schema::table('archipelago_player_games', function (Blueprint $table) {
            $table->foreign('game_id')->references('id')->on('archipelago_games');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('archipelago_player_games', function (Blueprint $table) {
            $table->dropForeign('archipelago_player_games_game_id_foreign');
            $table->dropColumn('game_id');
        });
        Schema::dropIfExists('archipelago_games');
    }
};
