<?php

namespace App\Http\Controllers;

use App\Models\LearningLog;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class SkillController
{
    public function index(Request $request)
    {
        $search = $request->string('q')->trim()->toString();
        $status = $request->string('status')->toString();
        $category = $request->string('category')->trim()->toString();

        $skills = Skill::query()
            ->withCount('learningLogs')
            ->withSum('learningLogs', 'duration_minutes')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%");
                });
            })
            ->when($category !== '', function ($query) use ($category) {
                $query->where('category', $category);
            })
            ->when(in_array($status, ['active', 'paused', 'completed'], true), function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->get();

        $totalSkills = Skill::count();
        $activeSkills = Skill::where('status', 'active')->count();
        $pausedSkills = Skill::where('status', 'paused')->count();
        $completedSkills = Skill::where('status', 'completed')->count();

        $sevenDaysAgo = Carbon::today()->subDays(6)->toDateString();
        $weeklyMinutes = (int) LearningLog::whereDate('learned_on', '>=', $sevenDaysAgo)
            ->sum('duration_minutes');

        $logDates = LearningLog::query()
            ->select('learned_on')
            ->distinct()
            ->orderByDesc('learned_on')
            ->pluck('learned_on')
            ->map(fn ($date) => Carbon::parse($date)->toDateString())
            ->flip();

        $streakDays = 0;
        $cursor = Carbon::today();

        if (! $logDates->has($cursor->toDateString()) && $logDates->has($cursor->copy()->subDay()->toDateString())) {
            $cursor->subDay();
        }

        while ($logDates->has($cursor->toDateString())) {
            $streakDays++;
            $cursor->subDay();
        }

        $stats = [
            'total_skills' => $totalSkills,
            'active_skills' => $activeSkills,
            'paused_skills' => $pausedSkills,
            'completed_skills' => $completedSkills,
            'weekly_minutes' => $weeklyMinutes,
            'streak_days' => $streakDays,
        ];

        return view('skills.index', compact('skills', 'search', 'status', 'category', 'stats', 'totalSkills', 'activeSkills', 'pausedSkills', 'completedSkills'));
    }

    public function create()
    {
        return view('skills.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'target' => ['required', 'string', 'max:50'],
            'status' => ['required', 'in:active,paused,completed'],
        ]);

        Skill::create($validated);

        return redirect()->route('skills.index')->with('success', 'Skill berhasil ditambahkan.');
    }

    public function show(Skill $skill)
    {
        $skill->load(['learningLogs' => fn ($query) => $query->latest('learned_on')->latest()]);

        return view('skills.show', compact('skill'));
    }

    public function edit(Skill $skill)
    {
        return view('skills.edit', compact('skill'));
    }

    public function update(Request $request, Skill $skill)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'target' => ['required', 'string', 'max:50'],
            'status' => ['required', 'in:active,paused,completed'],
        ]);

        $skill->update($validated);

        return redirect()->route('skills.index')->with('success', 'Skill berhasil diperbarui.');
    }

    public function destroy(Skill $skill)
    {
        $skill->delete();

        return redirect()->route('skills.index')->with('success', 'Skill berhasil dihapus.');
    }
}
