<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GeminiService
{
    public function generateCaption(array $data)
    {
        // Prompt diperketat agar AI hanya kasih 1 caption dengan format rapi
        $prompt = "Buatkan satu caption Instagram tentang {$data['konten']} "
                . "dengan tujuan {$data['tujuan']}, "
                . "untuk audiens {$data['audien']} (usia {$data['usia']}), "
                . "menggunakan gaya bahasa {$data['gaya']}. "
                . "Hasil harus berupa: \n"
                . "1 paragraf singkat (2–3 kalimat) + daftar hashtag di baris baru.\n"
                . "Jangan beri lebih dari 1 opsi caption.";

        $apiKey = env('GEMINI_API_KEY');
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash-latest:generateContent?key={$apiKey}";

        $response = Http::timeout(500) // perpanjang timeout jadi 120 detik
            ->withOptions([
                'connect_timeout' => 500,
                'read_timeout' => 500
            ])
            ->post($url, [
                'contents' => [[
                    'parts' => [[ 'text' => $prompt ]]
                ]]
            ]);

        if ($response->successful()) {
            $json = $response->json();
            $text = $json['candidates'][0]['content']['parts'][0]['text'] ?? "⚠️ Tidak ada teks dari API.";

            // Rapikan output biar tidak ada tanda aneh
            $text = trim($text);
            $text = preg_replace("/\*\*/", "", $text); // hilangkan bold ** jika ada
            return $text;
        }

        return "⚠️ Error dari API: " . $response->body();
    }

    public function generateCaptionFromImage(array $data, string $imagePath)
    {
        $prompt = "Analisis gambar ini lalu buatkan satu caption Instagram tentang {$data['konten']} "
                . "dengan tujuan {$data['tujuan']}, "
                . "untuk audiens {$data['audien']} (usia {$data['usia']}), "
                . "menggunakan gaya bahasa {$data['gaya']}. "
                . "Hasil harus berupa: \n"
                . "1 paragraf singkat (2–3 kalimat) + daftar hashtag di baris baru.\n"
                . "Jangan beri lebih dari 1 opsi caption.";

        $apiKey = env('GEMINI_API_KEY');
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash-latest:generateContent?key={$apiKey}";

        // Encode gambar ke base64
        $imageBase64 = base64_encode(file_get_contents($imagePath));

        $response = Http::timeout(120)
            ->withOptions([
                'connect_timeout' => 60,
                'read_timeout' => 120
            ])
            ->post($url, [
                'contents' => [[
                    'parts' => [
                        [ 'text' => $prompt ],
                        [ 'inline_data' => [
                            'mime_type' => 'image/jpeg',
                            'data' => $imageBase64
                        ]]
                    ]
                ]]
            ]);

        if ($response->successful()) {
            $json = $response->json();
            $text = $json['candidates'][0]['content']['parts'][0]['text'] ?? "⚠️ Tidak ada teks dari API.";

            // Rapikan output
            $text = trim($text);
            $text = preg_replace("/\*\*/", "", $text);
            return $text;
        }

        return "⚠️ Error dari API: " . $response->body();
    }
}
