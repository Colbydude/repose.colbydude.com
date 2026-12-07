<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
}
