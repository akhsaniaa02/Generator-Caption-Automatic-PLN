<?php

namespace App\Http\Controllers;

use App\Models\Caption;
use App\Services\GeminiService;
use Illuminate\Http\Request;

class CaptionController extends Controller
{
    public function index()
    {
        $riwayat = Caption::latest()->take(10)->get();
        return view('caption', [
            'riwayat' => $riwayat,
        ]);
    }

    public function generate(Request $request, GeminiService $geminiService)
    {
        $validated = $request->validate([
            'konten' => ['required', 'string', 'max:500'],
            'tujuan' => ['required', 'string'],
            'usia' => ['required', 'string'],
            'audien' => ['required', 'string'],
            'gaya' => ['required', 'string'],
        ]);

        $caption = $geminiService->generateCaption($validated);

        // Simpan ke riwayat sederhana
        Caption::create(['output' => $caption]);

        $riwayat = Caption::latest()->take(10)->get();

        return view('caption', [
            'caption' => $caption,
            'riwayat' => $riwayat,
        ]);
    }
}
