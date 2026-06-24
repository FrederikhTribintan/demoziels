<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    protected $fillable = [
        'nama_kelas',
        'program_kursus_id',
        'pengajar_id',
        'jadwal',
        'kapasitas',
    ];

    public function programKursus(): BelongsTo
    {
        return $this->belongsTo(ProgramKursus::class);
    }

    public function pengajar(): BelongsTo
    {
        return $this->belongsTo(Pengajar::class, 'pengajar_id');
    }

    public function pendaftarans(): HasMany
    {
        return $this->hasMany(Pendaftaran::class);
    }
}
