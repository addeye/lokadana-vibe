<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#161614">
    <title>LokaDana</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div id="toast-container" class="fixed top-4 right-4 z-50 flex flex-col gap-2"></div>

    <div class="lg:flex lg:min-h-screen">
        {{-- Sidebar (desktop) --}}
        <aside id="sidebar" class="hidden lg:flex lg:w-56 lg:flex-col lg:fixed lg:inset-y-0 bg-neutral border-r border-secondary/10 z-40">
            <div class="px-5 pt-6 pb-4">
                <h1 class="font-mono text-[1.3rem] font-medium tracking-[-0.02em]">LokaDana</h1>
            </div>
            <nav class="flex-1 flex flex-col gap-1 px-3">
                <button class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-[8px] font-mono text-[0.85rem] transition-colors" data-tab="beranda">
                    <span class="nav-icon w-5 h-5 shrink-0">@include('icons.home')</span>
                    <span>Beranda</span>
                </button>
                <button class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-[8px] font-mono text-[0.85rem] transition-colors" data-tab="riwayat">
                    <span class="nav-icon w-5 h-5 shrink-0">@include('icons.riwayat')</span>
                    <span>Riwayat</span>
                </button>
                <button class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-[8px] font-mono text-[0.85rem] transition-colors" data-tab="tambah">
                    <span class="nav-icon w-5 h-5 shrink-0">@include('icons.tambah')</span>
                    <span>Tambah</span>
                </button>
                <button class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-[8px] font-mono text-[0.85rem] transition-colors" data-tab="kategori">
                    <span class="nav-icon w-5 h-5 shrink-0">@include('icons.kategori')</span>
                    <span>Kategori</span>
                </button>
                <button class="nav-item flex items-center gap-3 px-3 py-2.5 rounded-[8px] font-mono text-[0.85rem] transition-colors" data-tab="profil">
                    <span class="nav-icon w-5 h-5 shrink-0">@include('icons.profil')</span>
                    <span>Profil</span>
                </button>
            </nav>
            <div class="px-5 py-4 font-mono text-[0.65rem] text-secondary/40">
                LokaDana v1.0
            </div>
        </aside>

        {{-- Main Content --}}
        <main id="main-content" class="flex-1 lg:ml-56 pb-24 lg:pb-0">
            @yield('content')
        </main>
    </div>

    {{-- Bottom Navigation (mobile) --}}
    <nav id="bottom-nav" class="fixed bottom-0 inset-x-0 lg:hidden bg-surface border-t border-secondary/10 z-40 px-2 pb-safe">
        <div class="flex items-start justify-around pt-2">
            <button class="nav-item flex flex-col items-center gap-0.5 px-2 py-1 rounded-[8px] font-mono text-[0.6rem] transition-colors" data-tab="beranda">
                <span class="nav-icon w-5 h-5">@include('icons.home')</span>
                <span>Beranda</span>
            </button>
            <button class="nav-item flex flex-col items-center gap-0.5 px-2 py-1 rounded-[8px] font-mono text-[0.6rem] transition-colors" data-tab="riwayat">
                <span class="nav-icon w-5 h-5">@include('icons.riwayat')</span>
                <span>Riwayat</span>
            </button>
            <button class="nav-item flex flex-col items-center gap-0.5 px-2 py-1 rounded-[8px] font-mono text-[0.6rem] transition-colors -mt-4" data-tab="tambah">
                <span class="flex items-center justify-center w-12 h-12 rounded-full bg-tertiary text-on-primary shadow-lg">@include('icons.tambah')</span>
                <span class="text-transparent">Tambah</span>
            </button>
            <button class="nav-item flex flex-col items-center gap-0.5 px-2 py-1 rounded-[8px] font-mono text-[0.6rem] transition-colors" data-tab="kategori">
                <span class="nav-icon w-5 h-5">@include('icons.kategori')</span>
                <span>Kategori</span>
            </button>
            <button class="nav-item flex flex-col items-center gap-0.5 px-2 py-1 rounded-[8px] font-mono text-[0.6rem] transition-colors" data-tab="profil">
                <span class="nav-icon w-5 h-5">@include('icons.profil')</span>
                <span>Profil</span>
            </button>
        </div>
    </nav>
</body>
</html>
