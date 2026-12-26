@extends('skills.layout')

@section('title', 'Skill Learning Tracker')

@section('content')
    @php
        $sevenDaysAgo = now()->subDays(6)->toDateString();
        $allLogs = $skills->flatMap->learningLogs;

        $computed7Days = $minutesLast7Days ?? $allLogs
            ->filter(fn ($l) => optional($l->learned_on)->toDateString() >= $sevenDaysAgo)
            ->sum('duration_minutes');

        if (isset($streakDays)) {
            $computedStreak = $streakDays;
        } else {
            $logDates = $allLogs
                ->map(fn ($l) => optional($l->learned_on)->toDateString())
                ->filter()
                ->unique()
                ->sortDesc()
                ->values();

            $computedStreak = 0;
            if ($logDates->isNotEmpty()) {
                $cursor = \Illuminate\Support\Carbon::parse($logDates->first());
                $today = now()->toDateString();
                $yesterday = now()->subDay()->toDateString();

                if ($cursor->toDateString() === $today || $cursor->toDateString() === $yesterday) {
                    $dateSet = $logDates->flip();
                    while ($dateSet->has($cursor->toDateString())) {
                        $computedStreak++;
                        $cursor->subDay();
                    }
                }
            }
        }

        $weeklyTarget = 300; // bisa diganti sesuai target mingguanmu
        $ringPercent = min(100, (int) round(($computed7Days / max(1, $weeklyTarget)) * 100));
        $radius = 34;
        $circumference = 2 * pi() * $radius;
        $dashOffset = $circumference * (1 - ($ringPercent / 100));
    @endphp

    <div style="display:grid;grid-template-columns:minmax(0,1.45fr) minmax(260px,0.9fr);gap:22px;align-items:start;">
        <div>
            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:14px;">
                <div>
                    <h2 style="margin:0;font-size:20px;font-weight:800;letter-spacing:0.01em;">SKILL ACTIVITY</h2>
                    <p style="margin:2px 0 0;color:var(--text-muted);font-size:13px;">{{ now()->translatedFormat('d M Y') }}</p>
                </div>
            </div>

            <form method="GET" action="{{ route('skills.index') }}" style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:16px;">
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari skill atau kategori..."
                    style="flex:1;min-width:190px;"
                >
                <select name="status" style="width:auto;min-width:140px;">
                    <option value="">Semua Status</option>
                    @foreach (['active', 'paused', 'completed'] as $st)
                        <option value="{{ $st }}" @selected(request('status') === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn">Filter</button>
            </form>

            <div class="skill-scroll-list">
                @forelse ($skills as $index => $skill)
                    @php
                        $isDarkCard = $index % 2 === 1;
                        $logsCount = $skill->learning_logs_count ?? $skill->learningLogs->count();
                        $totalMinutes = $skill->learning_logs_sum_duration_minutes ?? $skill->learningLogs->sum('duration_minutes');
                    @endphp
                    <div style="
                        display:grid;
                        grid-template-columns:minmax(0,1fr) auto;
                        gap:14px;
                        align-items:center;
                        padding:16px 18px;
                        border-radius:18px;
                        border:1px solid var(--border-soft);
                        background:{{ $isDarkCard ? 'var(--accent-dark)' : 'var(--accent-soft)' }};
                        color:{{ $isDarkCard ? '#ffffff' : 'var(--text-main)' }};
                    ">
                        <div style="min-width:0;">
                            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                                <a href="{{ route('skills.show', $skill) }}" style="font-size:16px;font-weight:800;text-decoration:none;color:inherit;">
                                    {{ strtoupper($skill->name) }}
                                </a>
                                <span class="badge badge-{{ $skill->status }}">{{ ucfirst($skill->status) }}</span>
                            </div>
                            <p style="margin:4px 0 10px;font-size:12.5px;opacity:0.85;">
                                {{ $skill->category ?: 'General' }} &middot; Target: {{ $skill->target }}
                            </p>
                            <div class="actions">
                                <a href="{{ route('skills.show', $skill) }}" class="btn btn-secondary" style="padding:5px 10px;font-size:12px;">Log</a>
                                <a href="{{ route('skills.edit', $skill) }}" class="btn btn-secondary" style="padding:5px 10px;font-size:12px;">Edit</a>
                                <form class="inline" action="{{ route('skills.destroy', $skill) }}" method="POST" onsubmit="return confirm('Hapus skill ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="padding:5px 10px;font-size:12px;">Hapus</button>
                                </form>
                            </div>
                        </div>

                        <div style="
                            min-width:74px;
                            padding:10px 12px;
                            border-radius:14px;
                            text-align:center;
                            background:var(--card-bg);
                            color:var(--text-main);
                            border:1px solid var(--border-soft);
                        ">
                            <div style="font-size:20px;font-weight:800;line-height:1.1;">{{ $totalMinutes }}</div>
                            <div style="font-size:11px;color:var(--text-muted);margin-top:2px;">mnt ({{ $logsCount }}x)</div>
                        </div>
                    </div>
                @empty
                    <div class="panel" style="text-align:center;color:var(--text-muted);">
                        Belum ada skill yang cocok dengan filter.
                    </div>
                @endforelse
            </div>
        </div>

        <div style="display:flex;flex-direction:column;gap:16px;">
            <div class="panel" style="margin-bottom:0;display:flex;align-items:center;gap:16px;">
                <svg width="84" height="84" viewBox="0 0 84 84" style="flex-shrink:0;transform:rotate(-90deg);">
                    <circle
                        cx="42" cy="42" r="{{ $radius }}"
                        fill="none"
                        stroke="var(--accent-soft)"
                        stroke-width="9"
                    />
                    <circle
                        cx="42" cy="42" r="{{ $radius }}"
                        fill="none"
                        stroke="var(--accent-dark)"
                        stroke-width="9"
                        stroke-linecap="round"
                        stroke-dasharray="{{ $circumference }}"
                        stroke-dashoffset="{{ $dashOffset }}"
                    />
                </svg>
                <div style="min-width:0;">
                    <div style="font-size:11px;font-weight:800;letter-spacing:0.06em;text-transform:uppercase;color:var(--text-muted);">
                        Target Mingguan
                    </div>
                    <div style="font-size:22px;font-weight:800;color:var(--accent-dark);line-height:1.15;">
                        {{ $ringPercent }}%
                    </div>
                    <div style="font-size:12.5px;color:var(--text-muted);margin-top:2px;">
                        {{ $computed7Days }} / {{ $weeklyTarget }} menit
                    </div>
                </div>
            </div>

    <div class="panel" style="margin-bottom:0;">
        <h3 style="margin:0 0 14px;font-size:15px;font-weight:800;">MY LEARNING</h3>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
            <div style="padding:12px;border-radius:14px;background:var(--bg-surface);border:1px solid var(--border-soft);">
                <div style="font-size:11.5px;color:var(--text-muted);">Total Skill</div>
                <div style="font-size:20px;font-weight:800;">{{ $totalSkills ?? $skills->count() }}</div>
            </div>
            <div style="padding:12px;border-radius:14px;background:var(--bg-surface);border:1px solid var(--border-soft);">
                <div style="font-size:11.5px;color:var(--text-muted);">Skill Active</div>
                <div style="font-size:20px;font-weight:800;">{{ $activeSkills ?? $skills->where('status', 'active')->count() }}</div>
            </div>
            <div style="padding:12px;border-radius:14px;background:var(--bg-surface);border:1px solid var(--border-soft);">
                <div style="font-size:11.5px;color:var(--text-muted);">Skill Paused</div>
                <div style="font-size:20px;font-weight:800;">{{ $pausedSkills ?? $skills->where('status', 'paused')->count() }}</div>
            </div>
            <div style="padding:12px;border-radius:14px;background:var(--bg-surface);border:1px solid var(--border-soft);">
                <div style="font-size:11.5px;color:var(--text-muted);">Skill Completed</div>
                <div style="font-size:20px;font-weight:800;">{{ $completedSkills ?? $skills->where('status', 'completed')->count() }}</div>
            </div>
            <div style="padding:12px;border-radius:14px;background:var(--bg-surface);border:1px solid var(--border-soft);">
                <div style="font-size:11.5px;color:var(--text-muted);">Belajar 7 Hari</div>
                <div style="font-size:18px;font-weight:800;">{{ $computed7Days }} mnt</div>
            </div>
            <div style="padding:12px;border-radius:14px;background:var(--bg-surface);border:1px solid var(--border-soft);">
                <div style="font-size:11.5px;color:var(--text-muted);">Streak Hari</div>
                <div style="font-size:18px;font-weight:800;">{{ $computedStreak }} hari</div>
            </div>
        </div>
    </div>

            <div style="padding:20px;border-radius:18px;background:var(--accent-dark);color:#ffffff;">
                <div style="font-size:12px;letter-spacing:0.06em;opacity:0.8;text-transform:uppercase;">Activity on the Platform</div>
                <div style="font-size:26px;font-weight:800;margin:8px 0 4px;">{{ $computed7Days }} menit</div>
                <div style="font-size:12.5px;opacity:0.85;">Akumulasi sesi 7 hari terakhir &middot; Streak {{ $computedStreak }} hari.</div>
            </div>
        </div>
    </div>

    <style>
        .skill-scroll-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            max-height: calc(100vh - 235px);
            overflow-y: auto;
            padding-right: 6px;
            scrollbar-width: thin;
            scrollbar-color: rgba(44, 65, 86, 0.32) transparent;
        }

        .skill-scroll-list::-webkit-scrollbar {
            width: 6px;
        }

        .skill-scroll-list::-webkit-scrollbar-thumb {
            background: rgba(44, 65, 86, 0.3);
            border-radius: 999px;
        }

        @media (max-width: 980px) {
            .main-area > div[style*="grid-template-columns"] {
                grid-template-columns: 1fr !important;
            }
            .skill-scroll-list {
                max-height: 460px;
            }
        }
    </style>
@endsection
