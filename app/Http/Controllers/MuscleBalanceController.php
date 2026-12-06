<?php

namespace App\Http\Controllers;

use App\Models\WorkoutProgram;
use App\Models\AIRecommendation;
use Inertia\Inertia;
use Inertia\Response;

class MuscleBalanceController extends Controller
{
    public function index(): Response
    {
        $programs = WorkoutProgram::query()
            ->where('user_id', auth()->id())
            ->latest()
            ->get(['id', 'name']);

        return Inertia::render('workout-programs/MuscleBalance', [
            'programs' => $programs,
        ]);
    }

    public function show(WorkoutProgram $workoutProgram): Response
    {
        abort_unless(
            $workoutProgram->user_id === auth()->id(),
            403
        );

        $exercises = $workoutProgram->exercises;
        $aiRecommendation = AIRecommendation::where(
            'user_id',
            auth()->id()
        )
            ->where('workout_program_id', $workoutProgram->id)
            ->latest()
            ->first();

        // Analisis keseluruhan berdasarkan kelompok otot
        $analysis = $exercises
            ->groupBy('muscle_group')
            ->map(function ($items, $muscleGroup) {
                return [
                    'muscle_group' => $muscleGroup,
                    'total_sets' => $items->sum('sets'),
                    'total_exercises' => $items->count(),
                ];
            })
            ->values();

        // Analisis berdasarkan hari dan sesi latihan
        $dayAnalysis = $exercises
            ->groupBy(function ($exercise) {
                return $exercise->workout_day ?: 'Hari Belum Ditentukan';
            })
            ->map(function ($dayExercises, $day) {

                $sessions = $dayExercises
                    ->groupBy(function ($exercise) {
                        return $exercise->session_name ?: 'Sesi Belum Ditentukan';
                    })
                    ->map(function ($sessionExercises, $sessionName) {

                        // Distribusi otot dalam setiap sesi
                        $muscleGroups = $sessionExercises
                            ->groupBy('muscle_group')
                            ->map(function ($items, $muscleGroup) {
                                return [
                                    'muscle_group' => $muscleGroup,
                                    'total_sets' => $items->sum('sets'),
                                    'total_exercises' => $items->count(),
                                ];
                            })
                            ->values();

                        return [
                            'session_name' => $sessionName,
                            'total_sets' => $sessionExercises->sum('sets'),
                            'total_exercises' => $sessionExercises->count(),
                            'muscle_groups' => $muscleGroups,
                        ];
                    })
                    ->values();

                return [
                    'workout_day' => $day,
                    'total_sets' => $dayExercises->sum('sets'),
                    'total_exercises' => $dayExercises->count(),
                    'sessions' => $sessions,
                ];
            })
            ->values();

        return Inertia::render('workout-programs/MuscleBalance', [
            'programs' => WorkoutProgram::where('user_id', auth()->id())
                ->latest()
                ->get(['id', 'name']),

            'selectedProgram' => $workoutProgram,

            'analysis' => $analysis,

            'dayAnalysis' => $dayAnalysis,
            'aiRecommendation' => $aiRecommendation?->recommendation,
        ]);
    }
}
