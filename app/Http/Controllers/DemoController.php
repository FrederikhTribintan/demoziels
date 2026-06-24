<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Demo;

class DemoController extends Controller
{
    public function index()
    {
        // Try to fetch the very first demo
        $demo = Demo::with('soals')->first();

        // If no demo exists, we provide a structured array so the frontend doesn't crash
        if (!$demo) {
            $demo = (object) [
                'judul_demo' => 'Belum Ada Demo',
                'link_video' => '',
                'soals' => []
            ];
        }

        $questions = [];
        if ($demo && isset($demo->soals)) {
            $questions = collect($demo->soals)->map(function($s) {
                return [
                    'text' => $s->pertanyaan,
                    'options' => [
                        ['label' => 'A', 'text' => $s->opsi_a, 'correct' => $s->jawaban_benar == 'A'],
                        ['label' => 'B', 'text' => $s->opsi_b, 'correct' => $s->jawaban_benar == 'B'],
                        ['label' => 'C', 'text' => $s->opsi_c, 'correct' => $s->jawaban_benar == 'C'],
                        ['label' => 'D', 'text' => $s->opsi_d, 'correct' => $s->jawaban_benar == 'D']
                    ]
                ];
            })->toArray();
        }

        return view('demo', compact('demo', 'questions'));
    }
}
