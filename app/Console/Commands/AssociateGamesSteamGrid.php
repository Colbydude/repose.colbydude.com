<?php

namespace App\Console\Commands;

use App\Models\ArchipelagoGame;
use App\Services\SteamGridDBAPIService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:associate-games-steam-grid')]
#[Description('Associate any (unlinked) Archipelago Games with a SteamGrid games')]
class AssociateGamesSteamGrid extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $service = new SteamGridDBAPIService;
        $games = ArchipelagoGame::whereNull('steamgrid_id')->get();

        foreach ($games as $game) {
            $this->info("Searching for {$game->archipelago_name}...");

            $response = $service->searchGame($game->archipelago_name);

            if ($response->count() == 0) {
                $this->line("No results for {$game->archipelago_name}!");

                continue;
            }

            $choice = $this->choice(
                'Which game to use?',
                $response->take(10)->pluck('name')->toArray(),
                0
            );

            $selection = $response->first(function ($value) use ($choice) {
                return $value['name'] == $choice;
            });

            $game->steamgrid_id = $selection['id'];
            $game->official_name = $selection['name'];
            $game->save();

            $this->info("{$game->archipelago_name} associated with {$selection['id']} - {$selection['name']}.");
        }

        $this->info('Done!');
    }
}
