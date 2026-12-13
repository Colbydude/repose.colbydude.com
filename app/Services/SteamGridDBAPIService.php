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
    public function downloadImagesForGame(string $gameId): void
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
     *
     * @return Collection<array-key, array<array-key, mixed>>
     */
    public function searchGame(string $search): Collection
    {
        return $this->getData("{$this->baseUri}/search/autocomplete/".rawurlencode($search));
    }

    /**
     * @see https://www.steamgriddb.com/api/v2#/grids/getgridsbygameid
     *
     * @param  array<string, string|int|float|bool>|null  $query
     * @return Collection<array-key, array<array-key, mixed>>
     */
    public function getGrids(string $gameId, ?array $query = null): Collection
    {
        return $this->getData("{$this->baseUri}/grids/game/{$gameId}", $query);
    }

    /**
     * @see https://www.steamgriddb.com/api/v2#/icons/geticonsbygameid
     *
     * @param  array<string, string|int|float|bool>|null  $query
     * @return Collection<array-key, array<array-key, mixed>>
     */
    public function getIcons(string $gameId, ?array $query = null): Collection
    {
        return $this->getData("{$this->baseUri}/icons/game/{$gameId}", $query);
    }

    /**
     * @see https://www.steamgriddb.com/api/v2#/logos/getlogosbygameid
     *
     * @param  array<string, string|int|float|bool>|null  $query
     * @return Collection<array-key, array<array-key, mixed>>
     */
    public function getLogos(string $gameId, ?array $query = null): Collection
    {
        return $this->getData("{$this->baseUri}/logos/game/{$gameId}", $query);
    }

    /**
     * Get a simple GET call to the SteamGridDB API and return the data as a collection.
     *
     * @param  array<string, string|int|float|bool>|null  $query
     * @return Collection<array-key, array<array-key, mixed>>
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
