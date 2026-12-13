<?php

namespace App\Console\Commands;

use App\Models\ArchipelagoGame;
use App\Services\SteamGridDBAPIService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

#[Signature('app:download-steam-grid-images')]
#[Description('Download SteamGrid images for the given games.')]
class DownloadSteamGridImages extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $service = new SteamGridDBAPIService;
        $games = ArchipelagoGame::whereNotNull('steamgrid_id')->get();

        Storage::disk('public')->makeDirectory('boxarts');
        Storage::disk('public')->makeDirectory('icons');
        Storage::disk('public')->makeDirectory('logos');

        foreach ($games as $game) {
            $this->info("Downloading default SteamGrid images for {$game->official_name} ({$game->steamgrid_id})...");
            $service->downloadImagesForGame($game->steamgrid_id);
        }

        $this->info('Done!');
    }
}
