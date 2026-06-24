<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemoSoal extends Model
{
    protected $fillable = [
        'demo_id',
        'pertanyaan',
        'opsi_a',
        'opsi_b',
        'opsi_c',
        'opsi_d',
        'jawaban_benar'
    ];

    public function demo()
    {
        return $this->belongsTo(Demo::class, 'demo_id');
    }
}
