<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Storage;

class ArchipelagoGame extends Model
{
    protected $fillable = [
        'archipelago_name',
        'official_name',
        'steamgrid_id',
        'boxart_override_id',
        'logo_override_id',
        'icon_override_id',
    ];

    protected function casts(): array
    {
        return [
            'boxart_override_id' => 'integer',
            'logo_override_id' => 'integer',
            'icon_override_id' => 'integer',
        ];
    }

    /**
     * @return Attribute<string|null, never>
     */
    protected function boxartUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            return $this->artworkUrl('boxart');
        });
    }

    /**
     * @return Attribute<string|null, never>
     */
    protected function iconUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            return $this->artworkUrl('icon');
        });
    }

    /**
     * @return Attribute<string|null, never>
     */
    protected function logoUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            return $this->artworkUrl('logo');
        });
    }

    public function artworkOverridePath(string $type, int $artworkId): string
    {
        return "{$type}s/overrides/{$this->id}/{$artworkId}.png";
    }

    private function artworkUrl(string $type): ?string
    {
        if (! $this->steamgrid_id) {
            return null;
        }

        $overrideId = $this->getAttribute("{$type}_override_id");
        $path = $overrideId !== null
            ? $this->artworkOverridePath($type, (int) $overrideId)
            : "{$type}s/{$this->steamgrid_id}.png";

        /** @var FilesystemAdapter $storage */
        $storage = Storage::disk('public');

        return $storage->exists($path) ? $storage->url($path) : null;
    }
}
