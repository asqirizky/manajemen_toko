<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'Laravel'))</title>

    <script>
        if (window.matchMedia('(min-width: 1024px)').matches) {
            document.documentElement.classList.add('sidebar-open');
        }
    </script>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-emerald-50/40 text-gray-900 antialiased">
    <div id="sidebar-overlay" class="fixed inset-0 z-30 bg-gray-900/40 backdrop-blur-sm"></div>

    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 p-3">
        <div class="flex h-full flex-col overflow-hidden rounded-2xl border border-emerald-800/40 bg-emerald-700 shadow-sm">
            <div class="sidebar-header flex h-16 items-center gap-2 rounded-t-2xl border-b border-emerald-600/40 px-4">
                <div class="brand-logo flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white/15 text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </div>
                <div class="brand-title min-w-0 flex-1 leading-tight">
                    <p class="truncate text-[11px] font-medium uppercase tracking-wide text-emerald-200">Sistem Informasi</p>
                    <p class="truncate text-sm font-semibold text-white">Manajemen Toko</p>
                </div>
                <button id="sidebar-toggle" type="button" class="sidebar-toggle ml-auto shrink-0 rounded-lg p-1.5 text-emerald-100 hover:bg-emerald-600 hover:text-white" aria-label="Buka atau tutup menu">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
            </div>

            <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4">
                <p class="menu-label px-3 pb-2 text-xs font-semibold uppercase tracking-wider text-emerald-200">Menu</p>
                <a href="{{ url('/') }}" class="nav-link relative flex items-center gap-3 rounded-[8px] bg-white/15 px-3 py-2.5 text-sm font-medium text-white transition-colors hover:bg-white/20">
                    <span class="active-indicator absolute inset-y-1.5 left-0 w-1 rounded-r-full bg-white" aria-hidden="true"></span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h3a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h3a1 1 0 001-1V10" />
                    </svg>
                    <span class="nav-label">Home</span>
                </a>
            </nav>

            <div class="rounded-b-2xl border-t border-emerald-600/40 p-3">
                <div class="user-card flex items-center gap-3 rounded-lg px-2 py-2">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/15 text-sm font-semibold text-white">A</div>
                    <div class="user-meta min-w-0">
                        <p class="truncate text-sm font-medium text-white">Admin</p>
                        <p class="truncate text-xs text-emerald-200">admin@kasir.test</p>
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <div id="content" class="flex min-h-screen flex-col">
        <header class="sticky top-3 z-20 flex h-16 items-center gap-3 rounded-[8px] border border-emerald-100 bg-white/80 px-4 backdrop-blur sm:px-6">
            <div class="flex items-center gap-2 text-sm text-gray-500">
                <span class="hidden sm:inline">Dashboard</span>
                <span class="hidden text-gray-300 sm:inline">/</span>
                <span class="font-medium text-gray-900">Home</span>
            </div>

            <div class="ml-auto flex items-center gap-2">
                <button type="button" class="rounded-lg p-2 text-gray-500 hover:bg-emerald-50 hover:text-emerald-700" aria-label="Notifikasi">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                </button>
                <div class="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-600 text-sm font-semibold text-white">A</div>
            </div>
        </header>

        <main class="flex-1 p-4 sm:p-6 lg:p-8">
            @yield('content')
        </main>
    </div>
</body>
</html>
