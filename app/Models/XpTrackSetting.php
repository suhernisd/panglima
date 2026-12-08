<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class XpTrackSetting extends Model
{
    protected $fillable = [
        'track',
        'minimum_xp',
        'icon',
        'color',
    ];

    protected function casts(): array
    {
        return [
            'minimum_xp' => 'integer',
        ];
    }

    public const TRACKS = [
        'penjelajah',
        'cendekia',
        'ksatria',
        'panglima',
    ];

    /**
     * Mengambil seluruh konfigurasi status PANGLIMA.
     */
    public static function getAllTracks()
    {
        return static::query()
            ->orderByRaw("
                CASE track
                    WHEN 'penjelajah' THEN 1
                    WHEN 'cendekia' THEN 2
                    WHEN 'ksatria' THEN 3
                    WHEN 'panglima' THEN 4
                    ELSE 99
                END
            ")
            ->get();
    }

    /**
     * Mengambil konfigurasi satu status berdasarkan key.
     */
    public static function getTrack(string $track): ?self
    {
        return static::where('track', $track)->first();
    }
}
