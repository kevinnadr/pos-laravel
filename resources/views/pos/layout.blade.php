<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Raket Murah Jogja - POS</title>
    @if(isset($pengaturan) && $pengaturan->logo)
    <link rel="icon" href="{{ asset('storage/' . $pengaturan->logo) }}">
    @endif
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Alpine Plugins -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/persist@3.13.3/dist/cdn.min.js"></script>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        [x-cloak] { display: none !important; }

        body { 
            font-family: 'Inter', sans-serif; 
            /* Latar belakang cerah dengan tekstur (mesh gradient) agar efek kaca sangat realistis */
            background-color: #f8fafc;
            background-image: 
                radial-gradient(at 0% 0%, hsla(217, 100%, 90%, 1) 0px, transparent 50%),
                radial-gradient(at 100% 100%, hsla(213, 100%, 86%, 1) 0px, transparent 50%),
                radial-gradient(at 0% 100%, hsla(214, 97%, 87%, 1) 0px, transparent 50%),
                radial-gradient(at 100% 0%, hsla(220, 100%, 92%, 1) 0px, transparent 50%);
            background-attachment: fixed;
        }
        
        /* Sidebar Active Tab */
        .sidebar-active { 
            background-color: #1e293b; 
            color: #ffffff; 
            border-left: 4px solid #3b82f6;
            font-weight: 600;
        }

        .sidebar-icon-only .sidebar-text { display: none; }
        .sidebar-icon-only a { justify-content: center; padding-left: 0; padding-right: 0; border-left-width: 0; }
        .sidebar-icon-only .sidebar-active { border-left-width: 4px; }
        .sidebar-icon-only .header-title { display: none; }
        .sidebar-icon-only .user-info { display: none; }

        .mobile-cashier-header,
        .mobile-cashier-nav,
        .mobile-admin-header,
        .mobile-admin-nav {
            display: none;
        }

        @media screen and (max-width: 767px) {
            body.cashier-tablet-layout {
                display: block !important;
                width: 100%;
                min-width: 0;
                height: auto !important;
                min-height: 100dvh;
                overflow-x: hidden !important;
                overflow-y: auto !important;
            }

            body.cashier-tablet-layout > .mobile-cashier-header {
                position: sticky;
                top: 0;
                z-index: 45;
                display: flex !important;
                width: 100%;
                height: 3.75rem;
                align-items: center;
                justify-content: space-between;
                gap: 0.75rem;
                padding: 0 0.875rem;
                background: #0f172a;
                border-bottom: 1px solid #1e293b;
            }

            body.cashier-tablet-layout > aside {
                display: none !important;
            }

            body.cashier-tablet-layout > main {
                display: block !important;
                width: 100%;
                height: auto !important;
                min-height: calc(100dvh - 3.75rem);
                overflow: visible !important;
                padding-bottom: calc(4.75rem + env(safe-area-inset-bottom));
            }

            body.cashier-tablet-layout > .mobile-cashier-nav {
                position: fixed;
                right: 0.5rem;
                bottom: max(0.5rem, env(safe-area-inset-bottom));
                left: 0.5rem;
                z-index: 50;
                display: grid !important;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                min-height: 3.5rem;
                padding: 0.35rem;
                border: 1px solid #1e293b;
                border-radius: 1rem;
                background: #0f172a;
                box-shadow: 0 8px 24px rgb(15 23 42 / 0.24);
            }

            body.cashier-tablet-layout .mobile-cashier-nav-link {
                display: flex;
                min-width: 0;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 0.15rem;
                border-radius: 0.7rem;
                color: #94a3b8;
                font-size: 0.625rem;
                font-weight: 600;
            }

            body.cashier-tablet-layout .mobile-cashier-nav-link.is-active {
                background: #1e293b;
                color: white;
            }

            body.cashier-tablet-layout .mobile-cashier-nav-link.is-active svg {
                color: #60a5fa;
            }
        }
        
        /* Custom scrollbar */
        .nav-scroll::-webkit-scrollbar { width: 4px; }
        .nav-scroll::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 4px; }

        @media screen and (min-width: 768px) and (max-width: 1199px) {
            body.cashier-tablet-layout {
                flex-direction: column;
                height: 100dvh;
                min-height: 0;
            }

            body.cashier-tablet-layout > aside {
                width: 100% !important;
                position: relative;
                height: 3.75rem;
                min-height: 3.75rem;
                flex-direction: row;
                align-items: center;
                border-right: 0;
                border-bottom: 1px solid #1e293b;
                overflow: visible;
            }

            body.cashier-tablet-layout > aside > div:first-child {
                order: 1;
                width: 100%;
                height: 3.75rem;
                justify-content: space-between !important;
                padding: 0 1rem;
            }

            body.cashier-tablet-layout > aside > div:first-child > div:first-child {
                display: flex !important;
            }

            body.cashier-tablet-layout .header-title {
                display: block !important;
            }

            body.cashier-tablet-layout > aside > div:first-child > button {
                position: static !important;
                display: flex;
                align-items: center;
                justify-content: center;
                width: 2.5rem;
                height: 2.5rem;
                margin-right: 0 !important;
                margin-left: auto !important;
                border-radius: 0.5rem;
                background: #1e293b;
            }

            body.cashier-tablet-layout > aside > nav {
                position: absolute;
                top: 100%;
                right: 0;
                left: 0;
                z-index: 30;
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 0.5rem;
                height: auto;
                padding: 0.75rem 1rem;
                border: 1px solid #1e293b;
                border-top: 0;
                border-radius: 0 0 0.75rem 0.75rem;
                background: #020617;
                box-shadow: 0 16px 24px rgb(15 23 42 / 0.2);
                overflow: visible;
            }

            body.cashier-tablet-layout > aside > nav a {
                margin-top: 0;
            }

            body.cashier-tablet-layout > aside:not(.tablet-nav-open) > nav {
                display: none;
            }

            body.cashier-tablet-layout .sidebar-text {
                display: inline !important;
            }

            body.cashier-tablet-layout > aside > nav a,
            body.cashier-tablet-layout .sidebar-icon-only a {
                justify-content: flex-start !important;
                width: auto;
                height: auto;
                padding: 0.65rem 0.8rem;
                border-left-width: 0;
                border-radius: 0.5rem;
                white-space: nowrap;
            }

            body.cashier-tablet-layout > aside > nav .sidebar-active {
                border-left: 4px solid #3b82f6;
            }

            body.cashier-tablet-layout .sidebar-icon-only .sidebar-active {
                border-left-width: 4px;
            }

            body.cashier-tablet-layout > aside > div:last-child {
                position: absolute;
                top: 0;
                right: 3.75rem;
                z-index: 2;
                height: 3.75rem;
                flex-direction: row;
                align-items: center;
                gap: 0.25rem;
                margin: 0;
                padding: 0 0.5rem;
                border-top: 0;
                border-left: 0;
            }

            body.cashier-tablet-layout > aside > div:last-child > div:first-child {
                display: flex !important;
                width: 2.25rem;
                height: 2.25rem;
                align-items: center;
                justify-content: center;
                padding: 0;
            }

            body.cashier-tablet-layout > aside > div:last-child > div:first-child > div:first-child {
                width: 2.25rem;
                height: 2.25rem;
                border-radius: 9999px;
                font-size: 0.875rem;
            }

            body.cashier-tablet-layout > aside > div:last-child .user-info {
                display: none !important;
            }

            body.cashier-tablet-layout > aside > div:last-child form {
                width: auto;
            }

            body.cashier-tablet-layout > aside > div:last-child form button {
                justify-content: center;
                width: auto;
                padding: 0.5rem;
            }

            body.cashier-tablet-layout > aside > div:last-child form .sidebar-text {
                display: none !important;
            }

            body.cashier-tablet-layout > main {
                width: 100%;
                height: auto;
                min-height: 0;
                min-width: 0;
                overflow-x: hidden;
                overflow-y: auto;
            }
        }

        @media screen and (max-width: 767px) {
            body.admin-responsive-layout {
                display: block !important;
                width: 100%;
                min-width: 0;
                height: auto !important;
                min-height: 100dvh;
                overflow-x: hidden !important;
                overflow-y: auto !important;
            }

            body.admin-responsive-layout > .mobile-admin-header {
                position: sticky;
                top: 0;
                z-index: 45;
                display: flex !important;
                width: 100%;
                height: 3.75rem;
                align-items: center;
                justify-content: space-between;
                gap: 0.75rem;
                padding: 0 0.875rem;
                background: #0f172a;
                border-bottom: 1px solid #1e293b;
            }

            body.admin-responsive-layout > aside {
                display: none !important;
            }

            body.admin-responsive-layout > main {
                display: block !important;
                width: 100%;
                height: auto !important;
                min-height: calc(100dvh - 3.75rem);
                overflow: visible !important;
                padding-bottom: calc(5.25rem + env(safe-area-inset-bottom));
            }

            body.admin-responsive-layout > .mobile-admin-nav {
                position: fixed;
                right: 0.5rem;
                bottom: max(0.5rem, env(safe-area-inset-bottom));
                left: 0.5rem;
                z-index: 50;
                display: grid !important;
                grid-template-columns: repeat(5, minmax(0, 1fr));
                min-height: 3.5rem;
                padding: 0.35rem;
                border: 1px solid #1e293b;
                border-radius: 1rem;
                background: #0f172a;
                box-shadow: 0 8px 24px rgb(15 23 42 / 0.24);
            }

            body.admin-responsive-layout .mobile-admin-nav-link {
                display: flex;
                min-width: 0;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 0.15rem;
                border-radius: 0.7rem;
                color: #94a3b8;
                font-size: 0.625rem;
                font-weight: 600;
            }

            body.admin-responsive-layout .mobile-admin-nav-link.is-active {
                background: #1e293b;
                color: white;
            }

            body.admin-responsive-layout .mobile-admin-nav-link.is-active svg {
                color: #60a5fa;
            }

            body.admin-responsive-layout > main > .p-6 {
                padding: 1rem;
            }

            body.admin-responsive-layout > main > .p-6 > .flex.justify-between.items-center.mb-6 {
                align-items: flex-start;
                flex-direction: column;
                gap: 1rem;
            }

            body.admin-responsive-layout > main > .p-6 > .flex.justify-between.items-center.mb-6 > .flex.flex-wrap.gap-2 {
                width: 100%;
            }

            body.admin-responsive-layout > main > .p-6 > .mb-6.bg-white.flex.gap-4 {
                flex-direction: column;
                gap: 0.75rem;
            }

            body.admin-responsive-layout > main > .p-6 > .mb-6.bg-white.flex.gap-4 > div:last-child {
                width: 100%;
            }

            body.admin-responsive-layout > main .grid.grid-cols-2 {
                grid-template-columns: minmax(0, 1fr);
            }

            body.admin-responsive-layout > main .col-span-2 {
                grid-column: span 1;
            }
        }

        @media screen and (min-width: 768px) and (max-width: 1199px) {
            body.admin-responsive-layout {
                flex-direction: column;
                height: 100dvh;
                min-height: 0;
            }

            body.admin-responsive-layout > aside {
                position: relative;
                width: 100% !important;
                height: 3.75rem;
                min-height: 3.75rem;
                flex-direction: row;
                align-items: center;
                overflow: visible;
                border-right: 0;
                border-bottom: 1px solid #1e293b;
            }

            body.admin-responsive-layout > aside > div:first-child {
                order: 1;
                width: 100%;
                height: 3.75rem;
                justify-content: space-between !important;
                padding: 0 1rem;
            }

            body.admin-responsive-layout > aside > div:first-child > div:first-child {
                display: flex !important;
            }

            body.admin-responsive-layout .header-title {
                display: block !important;
            }

            body.admin-responsive-layout > aside > div:first-child > button {
                position: static !important;
                display: flex;
                width: 2.5rem;
                height: 2.5rem;
                align-items: center;
                justify-content: center;
                margin-right: 0 !important;
                margin-left: auto !important;
                border-radius: 0.5rem;
                background: #1e293b;
            }

            body.admin-responsive-layout > aside > nav {
                position: absolute;
                top: 100%;
                right: 0;
                left: 0;
                z-index: 30;
                display: grid;
                grid-template-columns: repeat(5, minmax(0, 1fr));
                gap: 0.5rem;
                height: auto;
                padding: 0.75rem 1rem;
                border: 1px solid #1e293b;
                border-top: 0;
                border-radius: 0 0 0.75rem 0.75rem;
                background: #020617;
                box-shadow: 0 16px 24px rgb(15 23 42 / 0.2);
                overflow: visible;
            }

            body.admin-responsive-layout > aside:not(.tablet-nav-open) > nav {
                display: none;
            }

            body.admin-responsive-layout .sidebar-text {
                display: inline !important;
            }

            body.admin-responsive-layout > aside > nav a,
            body.admin-responsive-layout .sidebar-icon-only a {
                justify-content: flex-start !important;
                width: auto;
                height: auto;
                padding: 0.65rem 0.8rem;
                border-left-width: 0;
                border-radius: 0.5rem;
                white-space: nowrap;
            }

            body.admin-responsive-layout > aside > nav .sidebar-active,
            body.admin-responsive-layout .sidebar-icon-only .sidebar-active {
                border-left: 4px solid #3b82f6;
            }

            body.admin-responsive-layout > aside > div:last-child {
                position: absolute;
                top: 0;
                right: 3.75rem;
                z-index: 2;
                height: 3.75rem;
                flex-direction: row;
                align-items: center;
                gap: 0.25rem;
                margin: 0;
                padding: 0 0.5rem;
                border: 0;
            }

            body.admin-responsive-layout > aside > div:last-child > div:first-child {
                display: flex !important;
                width: 2.25rem;
                height: 2.25rem;
                align-items: center;
                justify-content: center;
                padding: 0;
            }

            body.admin-responsive-layout > aside > div:last-child > div:first-child > div:first-child {
                width: 2.25rem;
                height: 2.25rem;
                border-radius: 9999px;
                font-size: 0.875rem;
            }

            body.admin-responsive-layout > aside > div:last-child .user-info {
                display: none !important;
            }

            body.admin-responsive-layout > aside > div:last-child form {
                width: auto;
            }

            body.admin-responsive-layout > aside > div:last-child form button {
                justify-content: center;
                width: auto;
                padding: 0.5rem;
            }

            body.admin-responsive-layout > aside > div:last-child form .sidebar-text {
                display: none !important;
            }

            body.admin-responsive-layout > main {
                width: 100%;
                height: auto !important;
                min-height: 0;
                min-width: 0;
                overflow-x: hidden;
                overflow-y: auto;
            }
        }
    </style>
</head>
<body class="flex h-screen overflow-hidden text-slate-800 {{ Auth::user()->role === 'kasir' ? 'cashier-tablet-layout' : (Auth::user()->role === 'admin' ? 'admin-responsive-layout' : '') }}" x-data="{ sidebarOpen: $persist(false), tabletNavOpen: false }">

    @if(Auth::user()->role === 'kasir')
    <header class="mobile-cashier-header hidden">
        <a href="{{ route('pos') }}" class="flex min-w-0 items-center gap-2.5 text-white" aria-label="Beranda kasir">
            @if(isset($pengaturan) && $pengaturan->logo)
            <img src="{{ asset('storage/' . $pengaturan->logo) }}" alt="" class="h-8 w-8 shrink-0 rounded-full object-cover">
            @else
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-600 text-white">
                <i data-lucide="store" class="h-4 w-4"></i>
            </span>
            @endif
            <span class="truncate text-sm font-bold">{{ isset($pengaturan) ? $pengaturan->nama_toko : 'Raket Murah Jogja' }}</span>
        </a>
        <div class="flex shrink-0 items-center gap-2">
            <span class="flex h-8 w-8 items-center justify-center rounded-full border border-slate-700 bg-slate-800 text-xs font-bold text-white" aria-label="Akun {{ Auth::user()->name }}">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex h-8 w-8 items-center justify-center rounded-lg text-red-400 transition hover:bg-slate-800" title="Keluar" aria-label="Keluar">
                    <i data-lucide="log-out" class="h-4 w-4"></i>
                </button>
            </form>
        </div>
    </header>
    @endif

    @if(Auth::user()->role === 'admin')
    <header class="mobile-admin-header hidden">
        <a href="{{ route('dashboard') }}" class="flex min-w-0 items-center gap-2.5 text-white" aria-label="Beranda admin">
            @if(isset($pengaturan) && $pengaturan->logo)
            <img src="{{ asset('storage/' . $pengaturan->logo) }}" alt="" class="h-8 w-8 shrink-0 rounded-full object-cover">
            @else
            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-600 text-white">
                <i data-lucide="store" class="h-4 w-4"></i>
            </span>
            @endif
            <span class="truncate text-sm font-bold">{{ isset($pengaturan) ? $pengaturan->nama_toko : 'Raket Murah Jogja' }}</span>
        </a>
        <div class="flex shrink-0 items-center gap-2">
            <span class="flex h-8 w-8 items-center justify-center rounded-full border border-slate-700 bg-slate-800 text-xs font-bold text-white" aria-label="Akun {{ Auth::user()->name }}">
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </span>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex h-8 w-8 items-center justify-center rounded-lg text-red-400 transition hover:bg-slate-800" title="Keluar" aria-label="Keluar">
                    <i data-lucide="log-out" class="h-4 w-4"></i>
                </button>
            </form>
        </div>
    </header>
    @endif

    <!-- Sidebar (Dark Mode) -->
    <aside 
        class="flex flex-col z-20 shrink-0 relative text-white bg-slate-950 border-r border-slate-800 shadow-[4px_0_24px_rgba(0,0,0,0.05)]"
        x-init="$nextTick(() => $el.classList.add('transition-all', 'duration-300'))"
        :class="[sidebarOpen ? 'w-64' : 'w-24 sidebar-icon-only', tabletNavOpen && 'tablet-nav-open']">
        
        <!-- Header -->
        <div class="h-20 flex items-center px-6 relative" :class="!sidebarOpen && 'justify-center px-0'">
            <div class="flex items-center gap-3" :class="!sidebarOpen && 'hidden'">
                @if(isset($pengaturan) && $pengaturan->logo)
                <div class="w-9 h-9 rounded-xl overflow-hidden shrink-0 shadow-sm border border-slate-700">
                    <img src="{{ asset('storage/' . $pengaturan->logo) }}" alt="Logo" class="w-full h-full object-cover">
                </div>
                @else
                <div class="w-9 h-9 rounded-xl bg-blue-600 text-white flex items-center justify-center shrink-0 shadow-sm">
                    <i data-lucide="store" class="w-5 h-5"></i>
                </div>
                @endif
                <h1 class="header-title text-base font-bold text-white tracking-tight truncate whitespace-nowrap">{{ isset($pengaturan) ? $pengaturan->nama_toko : 'Raket Murah Jogja' }}</h1>
            </div>
            
            <!-- Toggle Button -->
            <button @click="if (window.matchMedia('(min-width: 768px) and (max-width: 1199px)').matches) { tabletNavOpen = !tabletNavOpen } else { sidebarOpen = !sidebarOpen }" :aria-expanded="tabletNavOpen" :aria-label="tabletNavOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi'" aria-controls="main-navigation" class="absolute right-4 text-slate-400 hover:text-white transition-colors p-1.5 rounded-lg hover:bg-slate-800" :class="!sidebarOpen && '!static !right-auto !mx-auto block'">
                <i data-lucide="menu" class="w-5 h-5"></i>
            </button>
        </div>

        <!-- Navigation -->
        <nav id="main-navigation" class="flex-1 overflow-y-auto nav-scroll py-4 pl-0 pr-0 space-y-1">
            @if(Auth::user()->role === 'admin')
            <a href="{{ route('dashboard') }}" class="flex items-center gap-4 px-6 py-3.5 text-sm transition-all duration-200 {{ request()->routeIs('dashboard') ? 'sidebar-active' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}" title="Dashboard">
                <i data-lucide="layout-dashboard" class="w-5 h-5 shrink-0"></i> 
                <span class="sidebar-text truncate">Dashboard</span>
            </a>
            @endif
            <a href="{{ route('produk') }}" class="flex items-center gap-4 px-6 py-3.5 text-sm transition-all duration-200 {{ request()->routeIs('produk') ? 'sidebar-active' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}" title="Manajemen Produk">
                <i data-lucide="package" class="w-5 h-5 shrink-0"></i> 
                <span class="sidebar-text truncate">Manajemen Produk</span>
            </a>
            @if(Auth::user()->role === 'admin')
            <a href="{{ route('laporan') }}" class="flex items-center gap-4 px-6 py-3.5 text-sm transition-all duration-200 {{ request()->routeIs('laporan') ? 'sidebar-active' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}" title="Laporan Penjualan">
                <i data-lucide="bar-chart-3" class="w-5 h-5 shrink-0"></i> 
                <span class="sidebar-text truncate">Laporan Penjualan</span>
            </a>
            <a href="{{ route('akun') }}" class="flex items-center gap-4 px-6 py-3.5 text-sm transition-all duration-200 {{ request()->routeIs('akun') ? 'sidebar-active' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}" title="Manajemen Akun">
                <i data-lucide="users" class="w-5 h-5 shrink-0"></i> 
                <span class="sidebar-text truncate">Manajemen Akun</span>
            </a>
            <a href="{{ route('setting') }}" class="flex items-center gap-4 px-6 py-3.5 text-sm transition-all duration-200 {{ request()->routeIs('setting') ? 'sidebar-active' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}" title="Pengaturan">
                <i data-lucide="settings" class="w-5 h-5 shrink-0"></i> 
                <span class="sidebar-text truncate">Pengaturan</span>
            </a>
            @elseif(Auth::user()->role === 'kasir')
            <a href="{{ route('pos') }}" class="flex items-center gap-4 px-6 py-3.5 text-sm transition-all duration-200 {{ request()->routeIs('pos') ? 'sidebar-active' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}" title="Point of Sale">
                <i data-lucide="shopping-cart" class="w-5 h-5 shrink-0"></i> 
                <span class="sidebar-text truncate">Point of Sale</span>
            </a>
            <a href="{{ route('riwayat') }}" class="flex items-center gap-4 px-6 py-3.5 text-sm transition-all duration-200 {{ request()->routeIs('riwayat') ? 'sidebar-active' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }}" title="Riwayat Transaksi">
                <i data-lucide="history" class="w-5 h-5 shrink-0"></i> 
                <span class="sidebar-text truncate">Riwayat Transaksi</span>
            </a>
            @endif
        </nav>

        <!-- User Info & Logout (Bottom) -->
        <div class="p-5 mt-4 flex flex-col gap-4 border-t border-slate-800" :class="!sidebarOpen && 'items-center px-0'">
            <div class="flex items-center gap-3" :class="!sidebarOpen && 'justify-center'">
                <div class="w-10 h-10 rounded-xl bg-slate-800 text-white flex items-center justify-center font-bold shrink-0 border border-slate-700">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="user-info">
                    <p class="text-sm font-bold truncate w-32 text-white">{{ Auth::user()->name }}</p>
                    <span class="text-slate-400 text-[11px] font-semibold uppercase tracking-widest">{{ Auth::user()->role }}</span>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST" class="w-full">
                @csrf
                <button type="submit" class="flex items-center gap-3 text-sm text-red-400 hover:text-red-300 hover:bg-red-500/10 px-3 py-2.5 rounded-xl font-medium transition-all w-full" :class="!sidebarOpen && 'justify-center px-0'" title="Keluar">
                    <i data-lucide="log-out" class="w-5 h-5 shrink-0"></i> 
                    <span class="sidebar-text">Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col bg-slate-50 h-screen overflow-y-auto shadow-[-5px_0_25px_rgba(0,0,0,0.1)] relative z-10">
        @yield('content')
    </main>

    @if(Auth::user()->role === 'admin')
    <nav class="mobile-admin-nav" aria-label="Navigasi admin">
        <a href="{{ route('dashboard') }}" @class(['mobile-admin-nav-link', 'is-active' => request()->routeIs('dashboard')]) @if(request()->routeIs('dashboard')) aria-current="page" @endif>
            <i data-lucide="layout-dashboard" class="h-5 w-5"></i>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('produk') }}" @class(['mobile-admin-nav-link', 'is-active' => request()->routeIs('produk')]) @if(request()->routeIs('produk')) aria-current="page" @endif>
            <i data-lucide="package" class="h-5 w-5"></i>
            <span>Produk</span>
        </a>
        <a href="{{ route('laporan') }}" @class(['mobile-admin-nav-link', 'is-active' => request()->routeIs('laporan')]) @if(request()->routeIs('laporan')) aria-current="page" @endif>
            <i data-lucide="bar-chart-3" class="h-5 w-5"></i>
            <span>Laporan</span>
        </a>
        <a href="{{ route('akun') }}" @class(['mobile-admin-nav-link', 'is-active' => request()->routeIs('akun')]) @if(request()->routeIs('akun')) aria-current="page" @endif>
            <i data-lucide="users" class="h-5 w-5"></i>
            <span>Akun</span>
        </a>
        <a href="{{ route('setting') }}" @class(['mobile-admin-nav-link', 'is-active' => request()->routeIs('setting')]) @if(request()->routeIs('setting')) aria-current="page" @endif>
            <i data-lucide="settings" class="h-5 w-5"></i>
            <span>Setting</span>
        </a>
    </nav>
    @endif

    @if(Auth::user()->role === 'kasir')
    <nav class="mobile-cashier-nav" aria-label="Navigasi kasir">
        <a href="{{ route('produk') }}" @class(['mobile-cashier-nav-link', 'is-active' => request()->routeIs('produk')]) @if(request()->routeIs('produk')) aria-current="page" @endif>
            <i data-lucide="package" class="h-5 w-5"></i>
            <span>Produk</span>
        </a>
        <a href="{{ route('pos') }}" @class(['mobile-cashier-nav-link', 'is-active' => request()->routeIs('pos')]) @if(request()->routeIs('pos')) aria-current="page" @endif>
            <i data-lucide="grid-2x2" class="h-5 w-5"></i>
            <span>Kasir</span>
        </a>
        <a href="{{ route('riwayat') }}" @class(['mobile-cashier-nav-link', 'is-active' => request()->routeIs('riwayat')]) @if(request()->routeIs('riwayat')) aria-current="page" @endif>
            <i data-lucide="history" class="h-5 w-5"></i>
            <span>Riwayat</span>
        </a>
    </nav>
    @endif

    <script>
        lucide.createIcons();
        
        // Re-initialize icons when alpine updates DOM (useful if icons disappear on toggle)
        document.addEventListener('alpine:initialized', () => {
            Alpine.effect(() => {
                setTimeout(() => lucide.createIcons(), 50);
            });
        });

        @if(session('low_stock_count'))
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'warning',
                title: 'Peringatan Stok!',
                text: 'Terdapat {{ session("low_stock_count") }} produk menipis yang perlu di-restock.',
                showConfirmButton: false,
                timer: 7000,
                timerProgressBar: true,
                showCloseButton: true,
                background: '#ffffff',
                color: '#0f172a',
                iconColor: '#f59e0b',
                padding: '0.75rem 1rem',
                customClass: {
                    popup: '!rounded-2xl !shadow-[0_10px_40px_-10px_rgba(0,0,0,0.2)] !border !border-slate-100',
                    title: '!font-bold !text-sm !m-0',
                    htmlContainer: '!text-xs !text-slate-500 !font-medium !m-0 !mt-1',
                    timerProgressBar: '!bg-amber-500',
                    closeButton: '!text-slate-400 hover:!text-slate-700 hover:!bg-slate-100 !rounded-full !transition-colors'
                }
            });
        });
        @endif
    </script>

    @yield('scripts')
</body>
</html>
