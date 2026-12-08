<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MemberProfile extends Model
{
    protected $fillable = [
        'user_id',
        'nik',
        'jenis_kelamin',
        'tahun_lahir',
        'kecamatan_id',
        'desa_id',
        'pendidikan_terakhir',
        'status_pekerjaan',
        'pekerjaan',
        'external_library_member_id',
    ];

    protected function casts(): array
    {
        return [
            'nik' => 'encrypted',
            'tahun_lahir' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (MemberProfile $profile) {
            if ($profile->isDirty('nik') && filled($profile->nik)) {
                $profile->nik_hash = hash_hmac(
                    'sha256',
                    $profile->nik,
                    config('app.key')
                );
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kecamatan(): BelongsTo
    {
        return $this->belongsTo(Kecamatan::class);
    }

    public function desa(): BelongsTo
    {
        return $this->belongsTo(Desa::class);
    }
}
