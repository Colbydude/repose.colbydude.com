<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

class SteamGridDBAPIService
{
    private string $baseUri = 'https://www.steamgriddb.com/api/v2';

    private string $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.steamgriddb.key');
    }

    /**
     * Download the first boxart, logo, and icon for the given gameId.
     */
    public function downloadImagesForGame(int $gameId): void
    {
        // Download Boxart Grid.
        $boxarts = $this->getGrids($gameId, ['dimensions' => '600x900']);
        Http::sink(storage_path("app/public/boxarts/{$gameId}.png"))->get($boxarts[0]['url']);
        Http::sink(storage_path("app/public/boxarts/{$gameId}-thumb.png"))->get($boxarts[0]['thumb']);

        // Download Logo.
        $logos = $this->getLogos($gameId);
        Http::sink(storage_path("app/public/logos/{$gameId}.png"))->get($logos[0]['url']);

        // Download Icon.
        $icons = $this->getIcons($gameId);
        Http::sink(storage_path("app/public/icons/{$gameId}.png"))->get($icons[0]['url']);
    }

    /**
     * @see https://www.steamgriddb.com/api/v2#/search/searchgrids
     */
    public function searchGame(string $search): Collection
    {
        $response = Http::withToken($this->apiKey)->get("{$this->baseUri}/search/autocomplete/{$search}");

        return collect($response['data']);
    }

    /**
     * @see https://www.steamgriddb.com/api/v2#/grids/getgridsbygameid
     */
    public function getGrids(int $gameId, ?array $query = null): Collection
    {
        $response = Http::withToken($this->apiKey)->get("{$this->baseUri}/grids/game/{$gameId}", $query);

        return collect($response['data']);
    }

    /**
     * @see https://www.steamgriddb.com/api/v2#/icons/geticonsbygameid
     */
    public function getIcons(int $gameId, ?array $query = null): Collection
    {
        $response = Http::withToken($this->apiKey)->get("{$this->baseUri}/icons/game/{$gameId}", $query);

        return collect($response['data']);
    }

    /**
     * @see https://www.steamgriddb.com/api/v2#/logos/getlogosbygameid
     */
    public function getLogos(int $gameId, ?array $query = null): Collection
    {
        $response = Http::withToken($this->apiKey)->get("{$this->baseUri}/logos/game/{$gameId}", $query);

        return collect($response['data']);
    }
}
