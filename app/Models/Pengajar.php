<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengajar extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'no_hp',
        'bidang_keahlian',
        'sertifikat_kompetensi',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function kelasDibuat()
    {
        return $this->hasMany(Kelas::class, 'pengajar_id');
    }
}
