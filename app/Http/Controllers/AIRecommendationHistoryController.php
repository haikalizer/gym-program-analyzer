<?php

namespace App\Http\Controllers;

use App\Models\AIRecommendation;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AIRecommendationHistoryController extends Controller
{
    public function index(Request $request): Response
    {
        $user = $request->user();

        // Hanya akun Premium yang dapat mengakses riwayat
        abort_unless($user->is_premium, 403);

        $recommendations = AIRecommendation::where(
            'user_id',
            $user->id
        )
            ->with('workoutProgram:id,name')
            ->latest()
            ->get();

        return Inertia::render('AIHistory/Index', [
            'recommendations' => $recommendations,
        ]);
    }
}