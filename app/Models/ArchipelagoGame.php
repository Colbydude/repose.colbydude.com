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
        'boxart_path',
        'logo_path',
        'icon_path',
    ];

    /**
     * @return Attribute<string|null, never>
     */
    protected function boxartUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (! $this->steamgrid_id) {
                return null;
            }

            $path = "boxarts/{$this->steamgrid_id}.png";
            /** @var FilesystemAdapter $storage */
            $storage = Storage::disk('public');

            return $storage->exists($path) ? $storage->url($path) : null;
        });
    }

    /**
     * @return Attribute<string|null, never>
     */
    protected function iconUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (! $this->steamgrid_id) {
                return null;
            }

            $path = "icons/{$this->steamgrid_id}.png";
            /** @var FilesystemAdapter $storage */
            $storage = Storage::disk('public');

            return $storage->exists($path) ? $storage->url($path) : null;
        });
    }

    /**
     * @return Attribute<string|null, never>
     */
    protected function logoUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (! $this->steamgrid_id) {
                return null;
            }

            $path = "logos/{$this->steamgrid_id}.png";
            /** @var FilesystemAdapter $storage */
            $storage = Storage::disk('public');

            return $storage->exists($path) ? $storage->url($path) : null;
        });
    }
}
