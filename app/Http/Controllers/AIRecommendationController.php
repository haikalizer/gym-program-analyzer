<?php

namespace App\Http\Controllers;

use App\Models\AIRecommendation;
use App\Models\WorkoutProgram;
use App\Services\GeminiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Throwable;

class AIRecommendationController extends Controller
{
    public function __construct(
        private GeminiService $geminiService
    ) {}

    public function store(WorkoutProgram $workoutProgram): JsonResponse
    {
        $user = auth()->user();

        abort_unless(
            $workoutProgram->user_id === $user->id,
            403
        );

        // Periksa rekomendasi yang sudah pernah disimpan
        $existingRecommendation = AIRecommendation::where(
            'user_id',
            $user->id
        )
            ->where('workout_program_id', $workoutProgram->id)
            ->latest()
            ->first();

        // Akun Free hanya boleh generate satu kali per program.
        // Jika sudah pernah generate, tampilkan hasil sebelumnya.
        if (!$user->is_premium && $existingRecommendation) {
            return response()->json([
                'recommendation' => $existingRecommendation->recommendation,
                'already_generated' => true,
            ]);
        }

        $exercises = $workoutProgram->exercises;

        if ($exercises->isEmpty()) {
            return response()->json([
                'message' => 'Program belum memiliki latihan untuk dianalisis.',
            ], 422);
        }

        $workoutData = [
            'program_name' => $workoutProgram->name,
            'total_exercises' => $exercises->count(),
            'total_sets' => $exercises->sum('sets'),

            'muscle_distribution' => $exercises
                ->groupBy('muscle_group')
                ->map(function ($items, $muscleGroup) {
                    return [
                        'muscle_group' => $muscleGroup,
                        'total_sets' => $items->sum('sets'),
                        'total_exercises' => $items->count(),
                    ];
                })
                ->values(),

            'workout_schedule' => $exercises
                ->groupBy(function ($exercise) {
                    return $exercise->workout_day ?: 'Hari Belum Ditentukan';
                })
                ->map(function ($dayExercises, $day) {
                    return [
                        'workout_day' => $day,
                        'total_sets' => $dayExercises->sum('sets'),
                        'sessions' => $dayExercises
                            ->groupBy(function ($exercise) {
                                return $exercise->session_name ?: 'Sesi Belum Ditentukan';
                            })
                            ->map(function ($sessionExercises, $sessionName) {
                                return [
                                    'session_name' => $sessionName,
                                    'total_sets' => $sessionExercises->sum('sets'),
                                    'muscle_groups' => $sessionExercises
                                        ->groupBy('muscle_group')
                                        ->map(function ($items, $muscleGroup) {
                                            return [
                                                'muscle_group' => $muscleGroup,
                                                'total_sets' => $items->sum('sets'),
                                            ];
                                        })
                                        ->values(),
                                ];
                            })
                            ->values(),
                    ];
                })
                ->values(),
        ];

        try {
            $recommendation = $this->geminiService
                ->generateWorkoutRecommendation($workoutData);

            // Simpan hasil AI ke database
            AIRecommendation::create([
                'user_id' => $user->id,
                'workout_program_id' => $workoutProgram->id,
                'recommendation' => $recommendation,
            ]);

            return response()->json([
                'recommendation' => $recommendation,
                'already_generated' => false,
            ]);

        } catch (Throwable $e) {
            Log::error('AI recommendation failed', [
                'error' => $e->getMessage(),
                'workout_program_id' => $workoutProgram->id,
            ]);

            return response()->json([
                'message' => 'Gagal menghasilkan rekomendasi AI. Silakan coba lagi.',
            ], 500);
        }
    }
}
