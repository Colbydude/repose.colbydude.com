<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class SteamGridDBAPIService
{
    private string $baseUri = 'https://www.steamgriddb.com/api/v2';

    private string $apiKey;

    public function __construct()
    {
        $apiKey = config('services.steamgriddb.key');

        if (! is_string($apiKey) || $apiKey === '') {
            throw new RuntimeException('The SteamGridDB API key is not configured.');
        }

        $this->apiKey = $apiKey;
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
        return $this->getData("{$this->baseUri}/search/autocomplete/" . rawurlencode($search));
    }

    /**
     * @see https://www.steamgriddb.com/api/v2#/grids/getgridsbygameid
     */
    public function getGrids(int $gameId, ?array $query = null): Collection
    {
        return $this->getData("{$this->baseUri}/grids/game/{$gameId}", $query);
    }

    /**
     * @see https://www.steamgriddb.com/api/v2#/icons/geticonsbygameid
     */
    public function getIcons(int $gameId, ?array $query = null): Collection
    {
        return $this->getData("{$this->baseUri}/icons/game/{$gameId}", $query);
    }

    /**
     * @see https://www.steamgriddb.com/api/v2#/logos/getlogosbygameid
     */
    public function getLogos(int $gameId, ?array $query = null): Collection
    {
        return $this->getData("{$this->baseUri}/logos/game/{$gameId}", $query);
    }

    /**
     * Get a simple GET call to the SteamGridDB API and return the data as a collection.
     */
    private function getData(string $url, ?array $query = null): Collection
    {
        $response = Http::withToken($this->apiKey)->get($url, $query)->throw();
        $data = $response->json('data');

        if (! is_array($data)) {
            throw new RuntimeException('SteamGridDB returned an invalid response.');
        }

        return collect($data);
    }
}
