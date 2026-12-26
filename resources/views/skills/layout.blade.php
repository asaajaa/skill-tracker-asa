<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Skill Learning Tracker')</title>
    <style>
        :root {
            --bg-canvas: #e6ecf2;
            --sidebar-bg: #b8cde0;
            --bg-surface: #f7f9fb;
            --card-bg: #ffffff;
            --border-soft: #d5dfe9;
            --text-main: #1d2935;
            --text-muted: #5e7082;
            --accent: #7da1c4;
            --accent-dark: #2c4156;
            --accent-soft: #dce8f2;
            --status-active-bg: #e6f2ed;
            --status-active-fg: #256853;
            --status-paused-bg: #f6efe0;
            --status-paused-fg: #8a621c;
            --status-done-bg: #e6eff7;
            --status-done-fg: #2f5d84;
            --danger-bg: #fbeaea;
            --danger-fg: #a63a3a;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: "Plus Jakarta Sans", "Inter", system-ui, -apple-system, sans-serif;
            background: var(--bg-canvas);
            color: var(--text-main);
            line-height: 1.5;
        }

        .app-shell {
            max-width: 1220px;
            min-height: calc(100vh - 36px);
            margin: 18px auto;
            display: grid;
            grid-template-columns: 236px minmax(0, 1fr);
            background: var(--bg-surface);
            border: 1px solid var(--border-soft);
            border-radius: 26px;
            overflow: hidden;
            box-shadow: 0 14px 36px rgba(29, 41, 53, 0.06);
        }

        @media (min-width: 901px) {
            .app-shell > aside,
            .app-shell > .sidebar {
                height: 100%;
                display: flex;
                flex-direction: column;
            }
        }

        .sidebar {
            background: linear-gradient(180deg, #c2d5e6 0%, #aec6dc 100%);
            padding: 24px 16px;
            display: flex;
            flex-direction: column;
            gap: 16px;
            border-right: 1px solid rgba(44, 65, 86, 0.12);
            height: calc(100vh - 36px);
            position: sticky;
            top: 18px;
        }

        .brand-box {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0 6px 16px;
            border-bottom: 1px solid rgba(44, 65, 86, 0.16);
        }

        .brand-mark {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            background: var(--accent-dark);
            color: #ffffff;
            display: grid;
            place-items: center;
            font-weight: 800;
            font-size: 14px;
            flex-shrink: 0;
        }

        .brand-title {
            margin: 0;
            font-size: 15px;
            font-weight: 800;
            letter-spacing: 0.02em;
            color: var(--accent-dark);
        }

        .brand-sub {
            margin: 2px 0 0;
            font-size: 11.5px;
            color: #364d63;
        }

        .side-section-label {
            margin: 12px 8px 6px;
            font-size: 10.5px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: rgba(29, 41, 53, 0.65);
        }

        .side-nav {
            display: flex;
            flex-direction: column;
        }

        .side-categories {
            flex: 1;
            min-height: 0;
            display: flex;
            flex-direction: column;
        }

        .side-category-scroll {
            overflow-y: auto;
            padding-right: 4px;
            scrollbar-width: thin;
            scrollbar-color: rgba(44, 65, 86, 0.35) transparent;
        }

        .side-category-scroll::-webkit-scrollbar {
            width: 5px;
        }

        .side-category-scroll::-webkit-scrollbar-thumb {
            background: rgba(44, 65, 86, 0.32);
            border-radius: 999px;
        }

        .side-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 12px;
            text-decoration: none;
            color: var(--accent-dark);
            font-size: 13.5px;
            font-weight: 600;
            border-bottom: 1px solid rgba(44, 65, 86, 0.14);
            transition: background 0.15s ease, transform 0.15s ease;
        }

        .side-link.is-category {
            padding: 9px 12px;
            font-size: 13px;
            border-bottom: 1px solid rgba(44, 65, 86, 0.08);
        }

        .side-link:last-child {
            border-bottom: none;
        }

        .side-link svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            opacity: 0.85;
        }

        .side-link.is-active,
        .side-link:hover {
            background: rgba(255, 255, 255, 0.85);
            border-radius: 12px;
            border-bottom-color: transparent;
            box-shadow: 0 4px 12px rgba(44, 65, 86, 0.08);
        }

        .main-area {
            padding: 24px 26px;
            min-width: 0;
        }

        .panel {
            background: var(--card-bg);
            border: 1px solid var(--border-soft);
            border-radius: 20px;
            padding: 22px 24px;
            margin-bottom: 18px;
            box-shadow: 0 6px 20px rgba(29, 41, 53, 0.03);
        }

        .field { margin-bottom: 13px; }
        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-main);
            margin-bottom: 5px;
        }

        input[type="text"],
        input[type="number"],
        input[type="date"],
        select,
        textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border-soft);
            border-radius: 12px;
            background: var(--bg-surface);
            color: var(--text-main);
            font-family: inherit;
            font-size: 14px;
        }

        input:focus, select:focus, textarea:focus {
            outline: 2px solid var(--accent-soft);
            border-color: var(--accent);
            background: var(--card-bg);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 15px;
            border-radius: 12px;
            border: 1px solid var(--accent-dark);
            background: var(--accent-dark);
            color: #ffffff;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn:hover { opacity: 0.92; }

        .btn-plus {
            width: 40px;
            height: 40px;
            padding: 0;
            border-radius: 12px;
            background: var(--accent-soft);
            color: var(--accent-dark);
            border-color: var(--border-soft);
            font-size: 22px;
            line-height: 1;
        }

        .btn-secondary {
            background: var(--bg-surface);
            color: var(--text-main);
            border-color: var(--border-soft);
        }

        .btn-danger {
            background: var(--danger-bg);
            color: var(--danger-fg);
            border-color: #e7c5c5;
        }

        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 700;
        }

        .badge-active { background: var(--status-active-bg); color: var(--status-active-fg); }
        .badge-paused { background: var(--status-paused-bg); color: var(--status-paused-fg); }
        .badge-completed { background: var(--status-done-bg); color: var(--status-done-fg); }

        .actions { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; }
        form.inline { display: inline; margin: 0; }

        .alert {
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: 14px;
            border: 1px solid var(--border-soft);
        }

        .alert-success {
            background: var(--status-active-bg);
            color: var(--status-active-fg);
            border-color: #bfe0d4;
        }

        .alert-error {
            background: var(--danger-bg);
            color: var(--danger-fg);
            border-color: #e7c5c5;
        }

        @media (max-width: 900px) {
            .app-shell {
                grid-template-columns: 1fr;
                border-radius: 18px;
                margin: 10px;
            }
            .sidebar {
                gap: 12px;
                padding: 16px;
                height: auto;
                position: static;
                border-right: none;
                border-bottom: 1px solid var(--border-soft);
            }
            .side-section-label { display: none; }
            .side-nav { flex-direction: row; gap: 8px; flex-wrap: wrap; }
            .side-category-scroll { max-height: 140px; }
            .side-link { border-bottom: none; background: rgba(255,255,255,0.45); border-radius: 10px; padding: 8px 12px; }
            .main-area { padding: 18px 16px; }
        }
    </style>
    @stack('styles')
</head>
<body>
    @php
        $defaultCategories = [
            'Language',
            'Office',
            'Data Analyst',
            'Programming',
            'Database',
            'Design',
            'Digital Marketing',
            'Communication',
            'Business',
        ];

        $dbCategories = \App\Models\Skill::query()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->all();

        $sidebarCategories = collect(array_merge($defaultCategories, $dbCategories))
            ->unique(fn ($c) => strtolower(trim($c)))
            ->values();

        $activeCategory = request('category');
    @endphp

    <div class="app-shell">
        <aside class="sidebar">
            <div>
                <div class="brand-box">
                    <div class="brand-mark">ST</div>
                    <div>
                        <h1 class="brand-title">SKILL TRACKER</h1>
                        <p class="brand-sub">Progres &amp; sesi harian</p>
                    </div>
                </div>

                <div class="side-section-label">Menu</div>
                <nav class="side-nav">
                    <a href="{{ route('skills.index') }}" class="side-link {{ request()->routeIs('skills.index') && ! $activeCategory ? 'is-active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                            <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                            <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                            <rect x="14" y="14" width="7" height="7" rx="1.5"/>
                        </svg>
                        <span>Daftar Skill</span>
                    </a>
                    <a href="{{ route('skills.create') }}" class="side-link {{ request()->routeIs('skills.create') ? 'is-active' : '' }}">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 8v8M8 12h8"/>
                        </svg>
                        <span>Tambah Skill</span>
                    </a>
                </nav>
            </div>

            <div class="side-categories">
                <div class="side-section-label">Kategori</div>
                <nav class="side-nav side-category-scroll">
                    @foreach ($sidebarCategories as $cat)
                        <a
                            href="{{ route('skills.index', ['category' => $cat]) }}"
                            class="side-link is-category {{ $activeCategory === $cat ? 'is-active' : '' }}"
                        >
                            <span>{{ $cat }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>
            <div style="margin-top:auto;padding-top:12px;border-top:1px solid rgba(44, 65, 86, 0.16);">
                <div style="font-size:11px;color:#364d63;margin-bottom:8px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">
                    {{ session('demo_user', 'demo@skilltracker.local') }}
                </div>
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn btn-secondary" style="width:100%;">Logout</button>
                </form>
            </div>
        </aside>

        <main class="main-area">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-error">
                    <ul style="margin:0; padding-left:18px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>
</html>
