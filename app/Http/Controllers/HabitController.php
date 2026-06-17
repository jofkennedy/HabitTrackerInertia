<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreHabitRequest;
use App\Http\Requests\UpdateHabitRequest;
use App\Models\Habit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class HabitController extends Controller
{
    public function index()
    {
        $habits = Auth::user()->habits()
            ->latest()
            ->get()
            ->map(function ($habit) {
                // Check if last_completed_at is today
                $completedToday = $habit->last_completed_at 
                    ? $habit->last_completed_at->isToday() 
                    : false;

                return [
                    'id' => $habit->id,
                    'name' => $habit->name,
                    'description' => $habit->description,
                    'frequency' => $habit->frequency,
                    'streak' => $habit->streak,
                    'completed_today' => $completedToday,
                    'last_completed_at' => $habit->last_completed_at 
                        ? $habit->last_completed_at->toIso8601String() 
                        : null,
                ];
            });

        return Inertia::render('Habits/Index', [
            'habits' => $habits
        ]);
    }

    public function create()
    {
        return Inertia::render('Habits/Create');
    }

    public function store(StoreHabitRequest $request)
    {
        Auth::user()->habits()->create($request->validated());

        return redirect()->route('habits.index')->with('message', 'Habit created successfully.');
    }

    public function edit(Habit $habit)
    {
        if ($habit->user_id !== Auth::id()) {
            abort(403);
        }

        return Inertia::render('Habits/Edit', [
            'habit' => [
                'id' => $habit->id,
                'name' => $habit->name,
                'description' => $habit->description,
                'frequency' => $habit->frequency,
            ]
        ]);
    }

    public function update(UpdateHabitRequest $request, Habit $habit)
    {
        $habit->update($request->validated());

        return redirect()->route('habits.index')->with('message', 'Habit updated successfully.');
    }

    public function destroy(Habit $habit)
    {
        if ($habit->user_id !== Auth::id()) {
            abort(403);
        }

        $habit->delete();

        return redirect()->route('habits.index')->with('message', 'Habit deleted successfully.');
    }

    public function toggle(Habit $habit)
    {
        if ($habit->user_id !== Auth::id()) {
            abort(403);
        }

        $today = now();

        if ($habit->last_completed_at && $habit->last_completed_at->isToday()) {
            // Undo completion today
            $habit->last_completed_at = null;
            $habit->streak = max(0, $habit->streak - 1);
        } else {
            // Check if completed yesterday to continue streak
            $completedYesterday = $habit->last_completed_at 
                ? $habit->last_completed_at->isYesterday() 
                : false;

            if ($completedYesterday) {
                $habit->streak += 1;
            } else {
                $habit->streak = 1;
            }

            $habit->last_completed_at = $today;
        }

        $habit->save();

        return redirect()->back();
    }
}
