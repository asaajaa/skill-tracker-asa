<?php

namespace App\Http\Controllers;

use App\Models\LearningLog;
use App\Models\Skill;
use Illuminate\Http\Request;

class LearningLogController
{
    public function store(Request $request, Skill $skill)
    {
        $validated = $request->validate([
            'learned_on' => ['required', 'date'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:1440'],
            'notes' => ['nullable', 'string'],
        ]);

        $skill->learningLogs()->create($validated);

        return back()->with('success', 'Catatan belajar berhasil disimpan.');
    }

    public function destroy(LearningLog $learningLog)
    {
        $learningLog->delete();

        return back()->with('success', 'Catatan belajar berhasil dihapus.');
    }

    public function update(Request $request, LearningLog $learningLog)
    {
        $validated = $request->validate([
            'learned_on' => ['required', 'date'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:1440'],
            'notes' => ['nullable', 'string'],
        ]);

        $learningLog->update($validated);

        return back()->with('success', 'Catatan belajar berhasil diperbarui.');
    }
}
