<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — AP Law Firm</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <div class="admin-shell">
        <aside class="sidebar">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
                <svg class="sidebar-logo" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <rect x="2" y="2" width="60" height="60" rx="8" stroke="#C9A24B" stroke-width="2"/>
                    <path d="M16 47L26.5 17H29.5L40 47H35.5L32.8 39H23.2L20.5 47H16ZM24.4 35H31.6L28 23.6L24.4 35Z" fill="#C9A24B"/>
                    <path d="M38 17H45.2C50 17 52.8 19.6 52.8 24.1C52.8 28.6 49.9 31.3 45 31.3H42V47H38V17ZM42 27.6H44.7C47.4 27.6 48.7 26.4 48.7 24.1C48.7 21.8 47.4 20.6 44.7 20.6H42V27.6Z" fill="#DFC07A"/>
                </svg>
                <div>
                    <div class="sidebar-name">AP Law Firm</div>
                    <div class="sidebar-sub">Panel Admin</div>
                </div>
            </a>

            <div class="nav-label">Kelola Konten</div>
            <nav class="sidebar-nav" aria-label="Menu admin">
                <a href="{{ route('admin.dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.practice-areas.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.practice-areas.*') ? 'active' : '' }}">
                    Area Praktik
                </a>
                <a href="{{ route('admin.consultations.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.consultations.*') ? 'active' : '' }}">
                    Konsultasi
                </a>
                <a href="{{ route('admin.legal-insights.index') }}"
                   class="sidebar-link {{ request()->routeIs('admin.legal-insights.*') ? 'active' : '' }}">
                    Wawasan Hukum
                </a>
            </nav>

            <div class="sidebar-footer">
                <form action="{{ route('admin.logout') }}" method="POST" style="width: 100%;">
                    @csrf
                    <button
                        type="submit"
                        style="width: 100%; padding: 8px 14px; border-radius: 8px; border: 1px solid rgba(201, 162, 75, 0.45); background: transparent; color: #F8FAFC; cursor: pointer;"
                    >
                        Log out
                    </button>
                </form>
            </div>
        </aside>

        <div class="admin-main">
            <header class="topbar">
                <div class="topbar-title">Panel Pengelolaan · AP Law Firm</div>
            </header>

            <main class="admin-content">
                @if (session('success'))
                    <div class="alert alert-success" role="status">
                        {{ session('success') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>