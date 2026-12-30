<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Website extends Model
{
    public const TAB_PLAYROOM = 'playroom';

    protected $fillable = [
        'title',
        'description',
        'image_path',
        'url',
        'alt_url',
        'sort_order',
        'roster_id',
        'roster_slot',
        'roster_name',
        'roster_url',
        'hidden',
        'tab',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['hidden' => 'boolean'];
    }

    protected $appends = ['image_url', 'location'];

    public function getImageUrlAttribute(): ?string
    {
        return $this->image_path ? Storage::url($this->image_path) : null;
    }

    /**
     * Which home-page tab the card sits in: 'playroom' when the card's `tab` column says
     * so (things the sibling Claudes made, handed over), otherwise 'minipc' when the URL points at the
     * mini-PC (its LAN address or its tailnet name), 'live' for everything else.
     */
    public function getLocationAttribute(): string
    {
        if ($this->tab === self::TAB_PLAYROOM) {
            return self::TAB_PLAYROOM;
        }

        $host = strtolower((string) parse_url($this->url, PHP_URL_HOST));

        return $host === '192.168.0.164' || str_ends_with($host, '.ts.net')
            ? 'minipc'
            : 'live';
    }
}
