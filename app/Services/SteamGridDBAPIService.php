<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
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

        if ($boxarts->count() > 0) {
            $this->downloadImage($boxarts[0]['url'], "boxarts/{$gameId}.png");
            $this->downloadImage($boxarts[0]['thumb'], "boxarts/{$gameId}-thumb.png");
        }

        // Download Logo.
        $logos = $this->getLogos($gameId);

        if ($logos->count() > 0) {
            $this->downloadImage($logos[0]['url'], "logos/{$gameId}.png");
        }

        // Download Icon.
        $icons = $this->getIcons($gameId);

        if ($icons->count() > 0) {
            $this->downloadImage($icons[0]['url'], "icons/{$gameId}.png");
        }
    }

    public function downloadImage(string $url, string $path): void
    {
        $image = Http::get($url)->throw()->body();

        if (! Storage::disk('public')->put($path, $image)) {
            throw new RuntimeException("Failed to save SteamGridDB image: {$path}");
        }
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
     * @return Collection<array-key, array<array-key, mixed>>
     */
    public function getArtwork(string $gameId, string $type, int $page): Collection
    {
        $query = ['page' => $page, 'limit' => 50];

        return match ($type) {
            'boxart' => $this->getGrids($gameId, [...$query, 'dimensions' => '600x900']),
            'logo' => $this->getLogos($gameId, $query),
            'icon' => $this->getIcons($gameId, $query),
            default => throw new \InvalidArgumentException('Invalid artwork type.'),
        };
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
