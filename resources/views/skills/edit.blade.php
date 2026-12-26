@extends('skills.layout')

@section('title', 'Edit Skill - ' . $skill->name)

@section('content')
    <div class="panel form-card-full">
        <div class="form-banner">
            <div>
                <span class="form-eyebrow">Perbarui Skill</span>
                <h2 style="margin:2px 0 0;font-size:20px;font-weight:800;">Edit Skill</h2>
                <p style="margin:4px 0 0;color:var(--text-muted);font-size:13px;">
                    {{ $skill->name }} &middot;
                    <span class="badge badge-{{ $skill->status }}">{{ ucfirst($skill->status) }}</span> &middot;
                    {{ $skill->learningLogs->count() }} sesi ({{ $skill->learningLogs->sum('duration_minutes') }} mnt)
                </p>
            </div>
            <a href="{{ route('skills.show', $skill) }}" class="btn btn-secondary">Detail</a>
        </div>

        <form action="{{ route('skills.update', $skill) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-grid-2">
                <div class="field">
                    <label for="name">Nama Skill</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $skill->name) }}" required>
                </div>

                <div class="field">
                    <label for="category">Kategori</label>
                    <input type="text" id="category" name="category" value="{{ old('category', $skill->category) }}">
                </div>
            </div>

            <div class="form-grid-2">
                <div class="field">
                    <label for="target">Target</label>
                    <input type="text" id="target" name="target" value="{{ old('target', $skill->target) }}" required>
                </div>

                <div class="field">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        @foreach (['active', 'paused', 'completed'] as $itemStatus)
                            <option value="{{ $itemStatus }}" @selected(old('status', $skill->status) === $itemStatus)>
                                {{ ucfirst($itemStatus) }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="actions" style="margin-top:16px;">
                <button type="submit" class="btn">Simpan Perubahan</button>
                <a href="{{ route('skills.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>

    <style>
        .form-card-full { width: 100%; margin-bottom: 0; }
        .form-banner { display:flex; justify-content:space-between; align-items:flex-start; gap:12px; padding:14px 16px; border-radius:14px; background:var(--accent-soft); border:1px solid var(--border-soft); margin-bottom:18px; }
        .form-eyebrow { font-size:11px; font-weight:800; text-transform:uppercase; letter-spacing:0.06em; color:var(--accent-dark); }
        .form-grid-2 { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:12px; }
        @media (max-width:720px) { .form-grid-2 { grid-template-columns:1fr; } }
    </style>
@endsection
