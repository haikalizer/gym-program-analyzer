<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class GeminiService
{
    public function generateWorkoutRecommendation(array $workoutData): string
    {
        $apiKey = config('services.groq.key');
        $model = config('services.groq.model');

        if (empty($apiKey)) {
            throw new RuntimeException('Groq API Key belum dikonfigurasi.');
        }

        $systemPrompt = "
            Kamu adalah AI fitness assistant profesional.

            Tugasmu adalah menganalisis program latihan berdasarkan
            data yang diberikan pengguna.

            Berikan analisis dalam bahasa Indonesia dengan struktur:

            1. Ringkasan kondisi program latihan.
            2. Kelompok otot dengan volume tertinggi.
            3. Kelompok otot dengan volume terendah.
            4. Potensi ketidakseimbangan distribusi latihan.
            5. Rekomendasi perbaikan program latihan.
            6. Alasan dari setiap rekomendasi.

            Ketentuan:
            - Gunakan data aktual yang diberikan.
            - Jangan mengarang data.
            - Jangan menganggap volume tinggi selalu lebih baik.
            - Berikan rekomendasi yang realistis.
            - Jangan memberikan diagnosis medis.
            - Jelaskan bahwa analisis volume set bukan penilaian
              medis atau standar latihan universal.
            - Gunakan bahasa yang mudah dipahami.
        ";

        $userPrompt = "Analisis program latihan berikut:\n\n"
            . json_encode(
                $workoutData,
                JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
            );

        $response = Http::withToken($apiKey)
            ->acceptJson()
            ->timeout(60)
            ->post(
                'https://api.groq.com/openai/v1/chat/completions',
                [
                    'model' => $model,
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => $systemPrompt,
                        ],
                        [
                            'role' => 'user',
                            'content' => $userPrompt,
                        ],
                    ],
                    'temperature' => 0.6,
                    'max_completion_tokens' => 2048,
                ]
            );

        $response->throw();

        $result = $response->json('choices.0.message.content');

        if (empty($result)) {
            throw new RuntimeException(
                'Groq tidak memberikan hasil analisis.'
            );
        }

        return $result;
    }
}
