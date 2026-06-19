<?php

namespace App\Http\Controllers;

use App\Models\Habit;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $user = Auth::user();
        $habits = $user->habits()->get();

        $totalHabits = $habits->count();
        $completedToday = $habits->filter(function ($habit) {
            return $habit->last_completed_at && $habit->last_completed_at->isToday();
        })->count();

        $completionPercentage = $totalHabits > 0
            ? round(($completedToday / $totalHabits) * 100)
            : 0;

        $totalStreak = $habits->sum('streak');
        $longestStreak = $habits->max('streak') ?? 0;

        // Per-habit data for bar chart
        $habitStats = $habits->map(function ($habit) {
            return [
                'id' => $habit->id,
                'name' => $habit->name,
                'streak' => $habit->streak,
                'completed_today' => $habit->last_completed_at
                    ? $habit->last_completed_at->isToday()
                    : false,
                'frequency' => $habit->frequency,
            ];
        })->values();

        return Inertia::render('Dashboard', [
            'stats' => [
                'totalHabits' => $totalHabits,
                'completedToday' => $completedToday,
                'completionPercentage' => $completionPercentage,
                'totalStreak' => $totalStreak,
                'longestStreak' => $longestStreak,
            ],
            'habitStats' => $habitStats,
        ]);
    }
}
