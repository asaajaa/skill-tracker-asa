@extends('skills.layout')

@section('title', $skill->name)

@section('content')
    <div class="stack-col">
        {{-- 1. Header Detail Skill --}}
        <div class="panel detail-hero">
            <div class="hero-banner">
                <div>
                    <span class="hero-eyebrow">Detail Skill</span>
                    <h2 class="hero-title">{{ $skill->name }}</h2>
                    <p class="hero-sub">Kelola catatan sesi belajar dan pantau akumulasi durasi.</p>
                </div>
                <div class="actions">
                    <span class="badge badge-{{ $skill->status }}">{{ ucfirst($skill->status) }}</span>
                    <a href="{{ route('skills.index') }}" class="btn btn-secondary">&larr; Kembali</a>
                    <a href="{{ route('skills.edit', $skill) }}" class="btn btn-secondary">Edit Skill</a>
                </div>
            </div>

            <div class="meta-pills">
                <span>Kategori: <strong>{{ $skill->category ?: '-' }}</strong></span>
                <span>Target: <strong>{{ $skill->target }}</strong></span>
                <span>Total: <strong>{{ $skill->learningLogs->sum('duration_minutes') }} menit</strong></span>
            </div>
        </div>

        {{-- 2. Tambah Catatan Belajar (memanjang ke kanan) --}}
        <div class="panel panel-flush">
            <div class="section-head-dark">
                <h3 style="margin:0;font-size:15.5px;font-weight:800;">Tambah Catatan Belajar</h3>
                <span class="mini-tag-light">Log Baru</span>
            </div>
            <form action="{{ route('skills.logs.store', $skill) }}" method="POST" class="log-form-wide">
                @csrf

                <div class="log-form-top">
                    <div class="field" style="margin-bottom:0;">
                        <label for="learned_on">Tanggal Belajar</label>
                        <input type="date" id="learned_on" name="learned_on" value="{{ old('learned_on', now()->toDateString()) }}" required>
                    </div>

                    <div class="field" style="margin-bottom:0;">
                        <label for="duration_minutes">Durasi (menit)</label>
                        <input type="number" id="duration_minutes" name="duration_minutes" min="1" max="1440" value="{{ old('duration_minutes', 30) }}" required>
                    </div>

                    <div class="field" style="margin-bottom:0;">
                        <label for="notes">Catatan</label>
                        <input type="text" id="notes" name="notes" value="{{ old('notes') }}" placeholder="Ringkasan materi atau latihan hari ini...">
                    </div>
                </div>

                <div class="log-form-submit">
                    <button type="submit" class="btn">Simpan Log</button>
                </div>
            </form>
        </div>

        {{-- 3. Riwayat Sesi Belajar (di bawah Tambah Catatan Belajar) --}}
        <div class="panel panel-flush">
            <div class="section-head-dark">
                <h3 style="margin:0;font-size:15.5px;font-weight:800;">Riwayat Sesi Belajar</h3>
                <span class="mini-tag-light">{{ $skill->learningLogs->count() }} sesi</span>
            </div>

            <div style="padding:18px 20px 20px;display:flex;flex-direction:column;gap:12px;">
                @forelse ($skill->learningLogs as $index => $log)
                    @php $isDark = $index % 2 === 1; @endphp
                    <div class="log-card {{ $isDark ? 'log-card-dark' : 'log-card-soft' }}">
                        <div class="log-card-main">
                            <div style="min-width:0;">
                                <div class="log-card-top">
                                    <span class="log-date">{{ $log->learned_on->format('d M Y') }}</span>
                                    <span class="log-iso">{{ $log->learned_on->format('Y-m-d') }}</span>
                                </div>
                                <p class="log-notes">{{ $log->notes ?: 'Tidak ada catatan tambahan.' }}</p>
                                <div class="actions" style="margin-top:10px;">
                                    <button
                                        type="button"
                                        class="btn btn-secondary"
                                        style="padding:6px 11px;font-size:12px;"
                                        onclick="toggleLogEdit({{ $log->id }})"
                                    >
                                        Edit
                                    </button>
                                    <form class="inline" action="{{ route('logs.destroy', $log) }}" method="POST" onsubmit="return confirm('Hapus catatan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger" style="padding:6px 11px;font-size:12px;">Hapus</button>
                                    </form>
                                </div>
                            </div>

                            <div class="log-dur-box">
                                <div class="log-dur-num">{{ $log->duration_minutes }}</div>
                                <div class="log-dur-unit">menit</div>
                            </div>
                        </div>

                        <div id="edit-log-{{ $log->id }}" class="log-edit-panel" style="display:none;">
                            <form action="{{ route('logs.update', $log) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <div class="log-edit-grid">
                                    <div class="field" style="margin-bottom:0;">
                                        <label for="learned_on_{{ $log->id }}">Tanggal Belajar</label>
                                        <input type="date" id="learned_on_{{ $log->id }}" name="learned_on" value="{{ old('learned_on', $log->learned_on->format('Y-m-d')) }}" required>
                                    </div>
                                    <div class="field" style="margin-bottom:0;">
                                        <label for="duration_minutes_{{ $log->id }}">Durasi (menit)</label>
                                        <input type="number" id="duration_minutes_{{ $log->id }}" name="duration_minutes" min="1" max="1440" value="{{ old('duration_minutes', $log->duration_minutes) }}" required>
                                    </div>
                                </div>
                                <div class="field" style="margin-top:10px;">
                                    <label for="notes_{{ $log->id }}">Catatan</label>
                                    <textarea id="notes_{{ $log->id }}" name="notes" rows="2">{{ old('notes', $log->notes) }}</textarea>
                                </div>
                                <div class="actions">
                                    <button type="submit" class="btn" style="padding:6px 12px;font-size:12px;">Simpan Perubahan</button>
                                    <button type="button" class="btn btn-secondary" style="padding:6px 12px;font-size:12px;" onclick="toggleLogEdit({{ $log->id }})">Batal</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="log-empty">
                        Belum ada catatan belajar untuk skill ini.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <style>
        .stack-col {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }
        .stack-col > .panel {
            margin-bottom: 0;
        }
        .detail-hero {
            padding: 18px 20px;
            background: var(--card-bg);
        }
        .hero-banner {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: flex-start;
            gap: 14px;
            padding: 16px 18px;
            border-radius: 16px;
            background: var(--accent-soft);
            border: 1px solid var(--border-soft);
        }
        .hero-eyebrow {
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--accent-dark);
        }
        .hero-title {
            margin: 2px 0 0;
            font-size: 22px;
            font-weight: 800;
            color: var(--text-main);
        }
        .hero-sub {
            margin: 3px 0 0;
            font-size: 13px;
            color: var(--text-muted);
        }
        .meta-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 14px;
            font-size: 12.5px;
            color: var(--text-main);
        }
        .meta-pills span {
            background: var(--bg-surface);
            border: 1px solid var(--border-soft);
            padding: 4px 12px;
            border-radius: 999px;
        }
        .panel-flush { padding: 0; overflow: hidden; }
        .section-head-dark {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            padding: 14px 20px;
            background: var(--accent-dark);
            color: #ffffff;
        }
        .mini-tag-light {
            font-size: 11.5px;
            font-weight: 700;
            color: #ffffff;
            background: rgba(255, 255, 255, 0.16);
            padding: 3px 9px;
            border-radius: 999px;
        }
        .log-form-wide {
            padding: 18px 20px 20px;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }
        .log-form-top {
            display: grid;
            grid-template-columns: 180px 150px minmax(0, 1fr);
            gap: 12px;
            align-items: end;
        }
        .log-form-submit {
            display: flex;
            justify-content: flex-start;
        }

        .log-card {
            border-radius: 16px;
            border: 1px solid var(--border-soft);
            overflow: hidden;
        }
        .log-card-soft {
            background: var(--accent-soft);
            color: var(--text-main);
        }
        .log-card-dark {
            background: var(--accent-dark);
            color: #ffffff;
        }
        .log-card-main {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 14px;
            align-items: center;
            padding: 15px 16px;
        }
        .log-card-top {
            display: flex;
            align-items: baseline;
            gap: 8px;
            flex-wrap: wrap;
        }
        .log-date { font-size: 15px; font-weight: 800; }
        .log-iso { font-size: 11.5px; opacity: 0.75; }
        .log-notes {
            margin: 4px 0 0;
            font-size: 13px;
            opacity: 0.9;
            word-break: break-word;
        }
        .log-dur-box {
            min-width: 72px;
            padding: 10px 12px;
            border-radius: 14px;
            text-align: center;
            background: var(--card-bg);
            color: var(--text-main);
            border: 1px solid var(--border-soft);
        }
        .log-dur-num { font-size: 20px; font-weight: 800; line-height: 1.1; }
        .log-dur-unit { font-size: 11px; color: var(--text-muted); margin-top: 2px; }

        .log-edit-panel {
            background: var(--card-bg);
            color: var(--text-main);
            border-top: 1px solid var(--border-soft);
            padding: 14px 16px;
        }
        .log-edit-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }
        .log-empty {
            text-align: center;
            color: var(--text-muted);
            padding: 26px 14px;
            border: 1px dashed var(--border-soft);
            border-radius: 16px;
            background: var(--bg-surface);
            font-size: 13.5px;
        }

        @media (max-width: 860px) {
            .log-form-top { grid-template-columns: 1fr; }
        }
        @media (max-width: 600px) {
            .log-edit-grid { grid-template-columns: 1fr; }
            .log-card-main { grid-template-columns: 1fr; }
            .log-dur-box { text-align: left; display: flex; align-items: baseline; gap: 6px; }
        }
    </style>

    <script>
        function toggleLogEdit(id) {
            const panel = document.getElementById(`edit-log-${id}`);
            if (!panel) return;
            panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
        }
    </script>
@endsection
