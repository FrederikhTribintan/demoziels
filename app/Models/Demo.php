<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Demo extends Model
{
    protected $fillable = ['judul_demo', 'link_video'];

    public function soals()
    {
        return $this->hasMany(DemoSoal::class, 'demo_id');
    }
}
