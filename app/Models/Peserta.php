<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peserta extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama',
        'email',
        'no_hp',
        'tanggal_lahir',
        'gender',
        'program_kursus',
        'status',
        'jadwal',
        'bukti_transfer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
