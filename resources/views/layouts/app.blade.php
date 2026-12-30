<!DOCTYPE html>
<html lang="id" class="krom poppins h-full bg-canvas">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'KickFlow - Sistem Pemesanan Lapangan Futsal Modern')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('kickflow/theme.css') }}">
    @if(request()->routeIs('home') || request()->is('/'))
        <script type="module" src="{{ asset('kickflow/ball.js') }}"></script>
    @endif
</head>
<body class="flex flex-col min-h-screen bg-canvas text-ink antialiased font-sans selection:bg-brand/25 selection:text-emphasis">

    <!-- Top Status Bar (Operational Notice) -->
    <div class="arena-notice text-xs hidden sm:block">
        <div class="max-w-7xl mx-auto flex items-center justify-between text-secondary">
            <div class="flex items-center gap-3">
                <span class="inline-flex items-center gap-1.5 text-emphasis font-medium">
                    <span class="w-2 h-2 rounded-full bg-brand animate-pulse"></span>
                    Arena Buka Hari Ini: 07:00 – 24:00 WIB
                </span>
                <span class="text-edge">•</span>
                <span>Standar Kompetisi FIFA & BFA</span>
            </div>
            <div class="flex items-center gap-4 text-[11px]">
                <span class="text-muted">Hotline WhatsApp: <strong class="text-ink">0812-3456-7890</strong></span>
                <span class="text-edge">•</span>
                <span class="text-muted">Garansi 100% Anti Double-Booking</span>
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <nav x-data="{ mobileOpen: false }" class="arena-nav sticky top-0 z-40" @click.outside="mobileOpen = false" @keydown.escape.window="mobileOpen = false">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="nav-row">

                <!-- Brand Logo & Main Nav -->
                <div class="nav-main on-teal flex items-center">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                        <div class="w-10 h-10 rounded-lg bg-card border border-edge group-hover:border-brand flex items-center justify-center text-brand transition-colors">
                            <svg class="w-7 h-7" viewBox="0 0 32 32" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="16" cy="16" r="14"/>
                                <path d="M16 9.5 22.2 14 19.8 21.4H12.2L9.8 14Z" fill="currentColor"/>
                                <path d="M16 10V5M10 14 5 12M12 21 9 25M20 21 23 25M22 14 27 12"/>
                                <path d="M11 3.2 16 6 21 3.2M3.2 10 5.7 12 3.2 20M6.5 26 9 24.5 14.5 29.5M25.5 26 23 24.5 17.5 29.5M28.8 10 26.3 12 28.8 20" fill="currentColor"/>
                            </svg>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-display text-lg font-bold tracking-tight text-ink group-hover:text-emphasis transition-colors">
                                Kick<span class="text-brand">Flow</span>
                            </span>
                            <span class="text-[9px] uppercase tracking-widest font-bold text-muted -mt-1">
                                Futsal Arena & Booking
                            </span>
                        </div>
                    </a>

                    <!-- Desktop Nav Links -->
                    <div class="nav-links">
                        <a href="{{ route('home') }}"
                           class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('home') ? 'bg-tint text-brand font-semibold border border-edge' : 'text-secondary hover:text-ink hover:bg-card' }}">
                            Beranda
                        </a>
                        <a href="{{ route('fields.index') }}"
                           class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('fields.*') ? 'bg-tint text-brand font-semibold border border-edge' : 'text-secondary hover:text-ink hover:bg-card' }}">
                            Daftar Lapangan
                        </a>
                        @auth
                            <a href="{{ route('bookings.index') }}"
                               class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('bookings.*') ? 'bg-tint text-brand font-semibold border border-edge' : 'text-secondary hover:text-ink hover:bg-card' }}">
                                Riwayat Pemesanan
                            </a>
                            @if(auth()->user()->role === 'admin')
                                <div class="h-4 w-px bg-line mx-2"></div>
                                <a href="{{ route('dashboard') }}"
                                   class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('dashboard') ? 'bg-tint text-info font-semibold border border-edge' : 'text-secondary hover:text-info hover:bg-card' }}">
                                    Dashboard
                                </a>
                                <a href="{{ route('admin.fields.index') }}"
                                   class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.fields.*') ? 'bg-tint text-brand font-semibold border border-edge' : 'text-secondary hover:text-brand hover:bg-card' }}">
                                    Kelola Lapangan
                                </a>
                                <a href="{{ route('admin.addons.index') }}"
                                   class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.addons.*') ? 'bg-tint text-brand font-semibold border border-edge' : 'text-secondary hover:text-brand hover:bg-card' }}">
                                    Item Tambahan
                                </a>
                                <a href="{{ route('admin.cashier.index') }}"
                                   class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('admin.cashier.*') ? 'bg-tint text-warning font-semibold border border-edge' : 'text-secondary hover:text-warning hover:bg-card' }}">
                                    Kasir
                                </a>
                            @endif
                        @endauth
                    </div>
                </div>

                <!-- Right Side Auth Menu -->
                <div class="nav-account on-teal">
                    @guest
                        <a href="{{ route('login') }}"
                           class="text-sm font-medium text-body hover:text-ink px-3.5 py-2 rounded-lg hover:bg-card transition-colors">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold text-on-brand bg-brand hover:bg-emphasis rounded-lg transition-colors shadow-sm">
                            Daftar Sekarang
                        </a>
                    @else
                        <div x-data="{ userMenu: false }" class="relative" @keydown.escape.window="userMenu = false">
                            <button :aria-expanded="userMenu" @click="userMenu = !userMenu"
                                    class="flex items-center gap-2.5 px-3 py-1.5 rounded-lg border border-edge hover:border-strong bg-card text-sm text-ink focus:outline-none transition-colors">
                                <span class="w-7 h-7 rounded bg-tint border border-edge text-brand flex items-center justify-center text-xs font-bold font-mono">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>
                                <span class="font-medium max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                                <span class="text-[10px] px-2 py-0.5 rounded font-mono uppercase {{ auth()->user()->role === 'admin' ? 'bg-info/15 text-info border border-info/30' : 'bg-brand/15 text-brand border border-brand/30' }}">
                                    {{ auth()->user()->role }}
                                </span>
                                <svg class="w-4 h-4 text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <div x-cloak x-show="userMenu"
                                 @click.outside="userMenu = false"
                                 x-transition:enter="transition ease-out duration-150"
                                 x-transition:enter-start="opacity-0 translate-y-1"
                                 x-transition:enter-end="opacity-100 translate-y-0"
                                 x-transition:leave="transition ease-in duration-100"
                                 x-transition:leave-start="opacity-100 translate-y-0"
                                 x-transition:leave-end="opacity-0 translate-y-1"
                                 class="nav-dropdown on-light absolute right-0 mt-2 w-52 bg-card rounded-xl shadow-2xl border border-edge py-1.5 z-50">
                                <div class="px-3 py-2 border-b border-line">
                                    <p class="text-xs text-secondary">Masuk sebagai</p>
                                    <p class="text-sm font-semibold text-ink truncate">{{ auth()->user()->email }}</p>
                                </div>
                                @if(auth()->user()->role === 'admin')
                                    <div class="py-1">
                                        <a href="{{ route('dashboard') }}" class="block px-3 py-1.5 text-xs text-secondary hover:text-info hover:bg-tint">Dashboard Admin</a>
                                        <a href="{{ route('admin.fields.index') }}" class="block px-3 py-1.5 text-xs text-secondary hover:text-brand hover:bg-tint">Kelola Lapangan</a>
                                        <a href="{{ route('admin.addons.index') }}" class="block px-3 py-1.5 text-xs text-secondary hover:text-brand hover:bg-tint">Item Tambahan</a>
                                        <a href="{{ route('admin.cashier.index') }}" class="block px-3 py-1.5 text-xs text-secondary hover:text-warning hover:bg-tint">Kasir & Konfirmasi</a>
                                    </div>
                                    <div class="h-px bg-line"></div>
                                @endif
                                <div class="py-1">
                                    <a href="{{ route('bookings.index') }}" class="block px-3 py-1.5 text-xs text-secondary hover:text-brand hover:bg-tint">Riwayat Pemesanan</a>
                                </div>
                                <div class="h-px bg-line"></div>
                                <div class="py-1">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full text-left px-3 py-1.5 text-xs text-danger hover:bg-tint">
                                            Keluar
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endguest
                </div>

                <!-- Mobile Menu Button -->
                <div class="nav-toggle on-teal">
                    <button aria-label="Menu navigasi" aria-controls="mobile-nav" :aria-expanded="mobileOpen" @click="mobileOpen = !mobileOpen"
                            class="p-2 rounded-lg text-secondary hover:text-ink hover:bg-card focus:outline-none">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            <path x-show="mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div id="mobile-nav" x-cloak x-show="mobileOpen"
             x-transition
             class="nav-drawer border-t border-line px-4 pt-3 pb-4 space-y-1 bg-soft">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-secondary hover:text-brand hover:bg-card">Beranda</a>
            <a href="{{ route('fields.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-secondary hover:text-brand hover:bg-card">Daftar Lapangan</a>
            @auth
                <a href="{{ route('bookings.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-secondary hover:text-brand hover:bg-card">Riwayat Pemesanan</a>
                @if(auth()->user()->role === 'admin')
                    <div class="h-px bg-line my-1"></div>
                    <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-info hover:bg-card">Dashboard Admin</a>
                    <a href="{{ route('admin.fields.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-brand hover:bg-card">Kelola Lapangan</a>
                    <a href="{{ route('admin.addons.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-brand hover:bg-card">Item Tambahan</a>
                    <a href="{{ route('admin.cashier.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-warning hover:bg-card">Kasir & Konfirmasi</a>
                @endif
                <div class="h-px bg-line my-1"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-sm font-medium text-danger hover:bg-card">
                        Keluar ({{ auth()->user()->name }})
                    </button>
                </form>
            @else
                <div class="pt-2 flex flex-col gap-2">
                    <a href="{{ route('login') }}" class="w-full text-center py-2 px-4 border border-edge rounded-lg text-sm font-medium text-body hover:bg-card">Masuk</a>
                    <a href="{{ route('register') }}" class="w-full text-center py-2 px-4 bg-brand text-on-brand font-semibold rounded-lg hover:bg-emphasis text-sm">Daftar Sekarang</a>
                </div>
            @endauth
        </div>
    </nav>

    <!-- Flash Messages (Athletic Toast / Alert) -->
    <div class="arena-alerts max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" class="flex items-center justify-between p-3.5 mb-4 text-emphasis rounded-xl bg-card border border-brand/40 shadow-lg">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-brand flex-shrink-0" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span class="text-sm font-medium text-ink">{{ session('success') }}</span>
                </div>
                <button @click="show = false" class="text-secondary hover:text-ink text-sm p-1">✕</button>
            </div>
        @endif

        @if(session('error') || $errors->any())
            <div x-data="{ show: true }" x-show="show" class="flex items-center justify-between p-3.5 mb-4 text-danger rounded-xl bg-alert border border-danger/40 shadow-lg">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-danger flex-shrink-0" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <div class="text-sm font-medium text-ink">
                        {{ session('error') ?? $errors->first() }}
                    </div>
                </div>
                <button @click="show = false" class="text-secondary hover:text-ink text-sm p-1">✕</button>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Athletic Arena Footer -->
    <footer class="arena-footer on-teal border-t border-line mt-20 text-secondary">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">

                <!-- Brand Info -->
                <div class="md:col-span-2 space-y-4">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-card border border-edge flex items-center justify-center text-brand">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10"/>
                                <circle cx="12" cy="12" r="2"/>
                            </svg>
                        </div>
                        <span class="font-display text-lg font-bold text-ink tracking-tight">
                            Kick<span class="text-brand">Flow</span>
                        </span>
                    </div>
                    <p class="text-sm text-secondary max-w-md leading-relaxed">
                        Sistem manajemen dan reservasi lapangan futsal modern berstandar turnamen. Dilengkapi teknologi anti double-booking real-time dan asisten AI pintar bertenaga Google Gemini.
                    </p>
                    <div class="text-xs text-muted flex items-center gap-2 pt-1 font-mono">
                        <span class="w-2 h-2 rounded-full bg-brand"></span>
                        Sistem Operasional Aktif • Laravel 13 & Google Gemini
                    </div>
                </div>

                <!-- Navigation Links -->
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-ink mb-4">Navigasi Utama</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="{{ route('home') }}" class="hover:text-brand transition-colors">Beranda</a></li>
                        <li><a href="{{ route('fields.index') }}" class="hover:text-brand transition-colors">Daftar Lapangan</a></li>
                        <li><a href="{{ route('bookings.index') }}" class="hover:text-brand transition-colors">Riwayat Pemesanan</a></li>
                        @auth
                            @if(auth()->user()->role === 'admin')
                                <li><a href="{{ route('dashboard') }}" class="hover:text-info transition-colors">Dashboard Admin</a></li>
                                <li><a href="{{ route('admin.fields.index') }}" class="hover:text-brand transition-colors">Kelola Lapangan</a></li>
                                <li><a href="{{ route('admin.cashier.index') }}" class="hover:text-warning transition-colors">Kasir & Point of Sale</a></li>
                            @endif
                        @endauth
                    </ul>
                </div>

                <!-- Contact & Support -->
                <div>
                    <h3 class="text-xs font-bold uppercase tracking-wider text-ink mb-4">Kontak & Lokasi</h3>
                    <ul class="space-y-2 text-sm text-secondary">
                        <li class="flex items-center gap-2">
                            <span class="text-brand">📍</span> Komplek Olahraga Senayan, Jakarta
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="text-brand">📱</span> WhatsApp: 0812-3456-7890
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="text-brand">✉️</span> support@kickflow.com
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="text-brand">⏰</span> 07:00 – 24:00 WIB (Setiap Hari)
                        </li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-line flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-muted">
                <p>&copy; {{ date('Y') }} KickFlow Futsal Arena. Seluruh hak cipta dilindungi undang-undang.</p>
                <div class="flex items-center gap-4">
                    <span>Sistem Reservasi Presisi</span>
                    <span>•</span>
                    <span>Validasi Multi-Kriteria</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Floating AI Chatbot Widget (KickFlow Tactical Arena Assistant) -->
    <div x-data="kickflowChatbot()" x-cloak class="assistant fixed bottom-6 right-6 z-50">

        @if(request()->routeIs('home'))
            <template x-teleport="#assistant-intro">
                <aside x-show="!isOpen && showTooltip" x-transition.opacity class="chat-welcome">
                    <div class="flex items-center gap-3">
                        <svg aria-hidden="true" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <rect width="16" height="12" x="4" y="8" rx="3"/>
                            <path d="M12 8V4H8M8 13v2m8-2v2M1 13v3m22-3v3"/>
                        </svg>
                        <div>
                            <span class="font-display font-bold text-sm text-ink">KickFlow Tactical AI</span>
                            <span class="block text-[11px] text-muted">Gemini 2.0 Flash</span>
                        </div>
                    </div>
                    <p class="text-secondary">Mau cari slot kosong hari ini atau langsung pesan jadwal futsal lewat percakapan AI?</p>
                    <button @click="toggleChat()" class="font-semibold text-xs text-on-brand bg-brand hover:bg-emphasis rounded-lg px-4 py-3">
                        <span>Mulai Tanya AI</span>
                        <span>→</span>
                    </button>
                    <button aria-label="Tutup saran asisten" @click="showTooltip = false" class="text-muted hover:text-ink p-2">✕</button>
                </aside>
            </template>
        @endif

        <!-- Floating Trigger Capsule (Expandable HUD Button) -->
        <button @click="toggleChat()"
                class="chat-trigger on-teal group relative flex items-center gap-2.5 p-2.5 sm:px-4 sm:py-3 bg-card hover:bg-tint border border-edge hover:border-brand text-ink rounded-full shadow-2xl shadow-black/80 hover:scale-[1.02] active:scale-95 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-brand/50"
                :aria-expanded="isOpen" :aria-label="isOpen ? 'Tutup Asisten AI KickFlow' : 'Buka Asisten AI KickFlow'">

            <!-- Animated Radar Ring on Icon -->
            <div class="relative w-9 h-9 rounded-full bg-tint border border-brand/40 flex items-center justify-center flex-shrink-0 group-hover:border-brand transition-colors">
                <span class="absolute inset-0 rounded-full bg-brand/20 radar-ring pointer-events-none"></span>
                <span class="relative z-10 text-brand">
                    <svg x-show="!isOpen" class="w-5 h-5 text-emphasis" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 11a9 9 0 0 1-9 9 10 10 0 0 1-4-.85L3 21l1.25-5.5A9 9 0 1 1 21 11Z"/>
                        <path d="M8 11h.01M12 11h.01M16 11h.01" stroke-width="2.6"/>
                    </svg>
                    <!-- Opened Icon: Close Vector -->
                    <svg x-show="isOpen" class="w-5 h-5 text-danger" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </span>
            </div>

            <!-- Capsule Text (Desktop) -->
            <div class="hidden sm:flex flex-col text-left pr-1">
                <span class="font-display text-xs font-bold text-ink flex items-center gap-1.5 leading-tight">
                    <span x-text="isOpen ? 'Tutup Asisten' : 'KickFlow Assistant'"></span>
                    <span class="text-[9px] bg-brand/20 text-emphasis border border-brand/40 px-1 py-0.2 rounded font-mono font-bold">AI</span>
                </span>
                <span class="text-[10px] text-secondary leading-tight" x-text="isOpen ? 'Kembali ke halaman' : 'Cek Jadwal & Reservasi'"></span>
            </div>
        </button>

        <!-- Chat Window Panel (The Arena Command Terminal) -->
        <div x-show="isOpen"
             @click.outside="isOpen = false"
             @keydown.escape.window="isOpen = false"
             x-transition:enter="transition cubic-bezier(0.16, 1, 0.3, 1) duration-200"
             x-transition:enter-start="opacity-0 translate-y-4 scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0 scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 scale-95"
             class="chat-panel absolute bottom-16 sm:bottom-20 right-0 w-[92vw] sm:w-[390px] h-[520px] max-h-[calc(100vh-6.5rem)] bg-card/98 backdrop-blur-2xl rounded-2xl shadow-[0_25px_60px_-15px_rgba(0,0,0,0.85),0_0_35px_rgba(16,185,129,0.15)] border border-edge flex flex-col overflow-hidden">

            <!-- Window Command Header -->
            <div class="chat-header on-teal border-b border-line px-4 py-3 flex items-center justify-between relative overflow-hidden flex-shrink-0">
                <!-- Subtle tactical background line -->
                <div class="absolute inset-0 tactical-grid opacity-20 pointer-events-none"></div>

                <div class="flex items-center gap-3 relative z-10">
                    <div class="relative">
                        <div class="w-9 h-9 rounded-xl bg-tint border border-brand/30 flex items-center justify-center text-brand shadow-inner">
                            <svg class="w-5 h-5 text-emphasis" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect width="16" height="12" x="4" y="8" rx="2"/>
                                <path d="M12 8V4H8"/>
                                <circle cx="9" cy="14" r="1" fill="currentColor"/>
                                <circle cx="15" cy="14" r="1" fill="currentColor"/>
                            </svg>
                        </div>
                        <span class="absolute -bottom-0.5 -right-0.5 w-2 h-2 bg-brand border-2 border-card rounded-full animate-ping"></span>
                        <span class="absolute -bottom-0.5 -right-0.5 w-2 h-2 bg-[#00e575] border-2 border-card rounded-full"></span>
                    </div>
                    <div>
                        <div class="flex items-center gap-1.5">
                            <h4 class="font-display font-bold text-sm text-ink">KickFlow Tactical AI</h4>
                            <span class="text-[9px] bg-brand/20 text-emphasis border border-brand/30 px-1.5 py-0.2 rounded font-mono font-bold">2.0 FLASH</span>
                        </div>
                        <div class="flex items-center gap-1.5 text-[10px] text-secondary font-mono">
                            <span class="w-1.5 h-1.5 rounded-full bg-brand"></span>
                            <span>{{ auth()->user()?->role === 'admin' ? 'Siap Ringkas Operasional' : 'Siap Reservasi & Cek Jadwal' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Window Actions -->
                <div class="flex items-center gap-1 relative z-10">
                    <!-- Clear Chat History -->
                    <button @click="clearChat()"
                            title="Reset percakapan"
                            class="p-1.5 rounded-lg text-muted hover:text-ink hover:bg-tint transition-colors">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/>
                            <path d="M3 3v5h5"/>
                        </svg>
                    </button>

                    <!-- Minimize / Close button -->
                    <button @click="isOpen = false"
                            class="p-1.5 rounded-lg text-secondary hover:text-ink hover:bg-tint transition-colors"
                            title="Kecilkan / Tutup chat">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Messages Log -->
            <div x-ref="chatMessages" class="flex-1 p-4 overflow-y-auto space-y-4 bg-canvas text-sm">

                <!-- Tactical Briefing Screen (Displayed when no user messages) -->
                <template x-if="messages.length === 0">
                    <div class="space-y-4 py-2">
                        <!-- Briefing Card -->
                        <div class="bg-card border border-edge rounded-2xl p-4 sm:p-5 relative overflow-hidden">
                            <div class="flex items-center gap-3 mb-2.5">
                                <div class="w-8 h-8 rounded-lg bg-tint border border-brand/40 flex items-center justify-center text-brand">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <circle cx="12" cy="12" r="10"/>
                                        <polygon points="12 6 12 12 16 14"/>
                                    </svg>
                                </div>
                                <div>
                                    <h5 class="font-display font-bold text-sm text-ink">Pusat Asisten Taktis Futsal</h5>
                                    <span class="text-[10px] font-mono text-emphasis">Siap melayani reservasi instan 24/7</span>
                                </div>
                            </div>
                            <p class="text-xs text-secondary leading-relaxed">
                                Halo tim! Saya asisten cerdas resmi KickFlow. Anda dapat langsung menanyakan jadwal lapangan yang kosong, harga sewa, atau langsung menginstruksikan saya membuat booking.
                            </p>
                        </div>

                        <!-- Role-specific Action Prompt Cards -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
                            @if(auth()->user()?->role === 'admin')
                                <button @click="sendQuick('Ringkasan operasional hari ini')"
                                        class="p-3 bg-card hover:bg-tint border border-brand/30 hover:border-brand rounded-xl text-left transition-all duration-150 group">
                                    <div class="flex items-center gap-1.5 font-bold text-emphasis transition-colors">
                                        <span>📊</span>
                                        <span>Briefing Hari Ini</span>
                                    </div>
                                    <p class="text-[11px] text-muted mt-1 line-clamp-1">Booking, pending, belum lunas, lapangan aktif</p>
                                </button>
                                <button @click="inputMessage = 'Konfirmasi booking #KF-'; $refs.chatInput.focus()"
                                        class="p-3 bg-card hover:bg-tint border border-edge hover:border-info/60 rounded-xl text-left transition-all duration-150 group">
                                    <div class="flex items-center gap-1.5 font-bold text-ink group-hover:text-info transition-colors">
                                        <span>✓</span>
                                        <span>Konfirmasi Booking</span>
                                    </div>
                                    <p class="text-[11px] text-muted mt-1 line-clamp-1">Masukkan nomor tiket, lalu setujui aksi</p>
                                </button>
                                <button @click="inputMessage = 'Batalkan booking #KF-'; $refs.chatInput.focus()"
                                        class="p-3 bg-card hover:bg-tint border border-edge hover:border-danger/60 rounded-xl text-left transition-all duration-150 group">
                                    <div class="flex items-center gap-1.5 font-bold text-ink group-hover:text-danger transition-colors">
                                        <span>×</span>
                                        <span>Batalkan Booking</span>
                                    </div>
                                    <p class="text-[11px] text-muted mt-1 line-clamp-1">Butuh persetujuan sebelum data berubah</p>
                                </button>
                            @else
                                <button @click="sendQuick('Bantu pilihkan lapangan')"
                                        class="p-3 bg-card hover:bg-tint border border-brand/30 hover:border-brand rounded-xl text-left transition-all duration-150 group">
                                    <div class="flex items-center gap-1.5 font-bold text-emphasis transition-colors">
                                        <span>✨</span>
                                        <span>Cari Lapangan Cocok</span>
                                    </div>
                                    <p class="text-[11px] text-muted mt-1 line-clamp-1">Jawab tanggal, jam, durasi, dan budget</p>
                                </button>
                                <button @click="sendQuick('Cek lapangan yang tersedia')"
                                        class="p-3 bg-card hover:bg-tint border border-edge hover:border-brand/60 rounded-xl text-left transition-all duration-150 group">
                                    <div class="flex items-center gap-1.5 font-bold text-ink group-hover:text-emphasis transition-colors">
                                        <span>🏟️</span>
                                        <span>Cek Slot Kosong</span>
                                    </div>
                                    <p class="text-[11px] text-muted mt-1 line-clamp-1">Lihat arena yang tersedia hari ini</p>
                                </button>
                                <button @click="sendQuick('Pesan lapangan Garuda Sport besok jam 19:00 selama 2 jam')"
                                        class="p-3 bg-card hover:bg-tint border border-brand/30 hover:border-brand rounded-xl text-left transition-all duration-150 group">
                                    <div class="flex items-center gap-1.5 font-bold text-emphasis transition-colors">
                                        <span>⚡</span>
                                        <span>Booking via Chat</span>
                                    </div>
                                    <p class="text-[11px] text-muted mt-1 line-clamp-1">Reservasi otomatis tanpa form ribet</p>
                                </button>
                                <button @click="sendQuick('Cek status booking saya')"
                                        class="p-3 bg-card hover:bg-tint border border-edge hover:border-info/60 rounded-xl text-left transition-all duration-150 group">
                                    <div class="flex items-center gap-1.5 font-bold text-ink group-hover:text-info transition-colors">
                                        <span>📋</span>
                                        <span>Status Reservasi</span>
                                    </div>
                                    <p class="text-[11px] text-muted mt-1 line-clamp-1">Lihat kode tiket & jadwal main tim</p>
                                </button>
                            @endif
                        </div>
                    </div>
                </template>

                <!-- Conversation Stream -->
                <template x-for="(item, index) in messages" :key="index">
                    <div class="flex items-start gap-2.5" :class="item.role === 'user' ? 'justify-end' : 'justify-start'">

                        <!-- Assistant Avatar -->
                        <template x-if="item.role === 'assistant'">
                            <div class="w-7 h-7 rounded-lg bg-tint border border-brand/40 text-brand flex items-center justify-center flex-shrink-0 text-xs mt-1 shadow-sm">
                                <svg class="w-3.5 h-3.5 text-emphasis" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="10"/>
                                    <circle cx="12" cy="12" r="2"/>
                                </svg>
                            </div>
                        </template>

                        <!-- Bubble Box -->
                        <div class="max-w-[88%] flex flex-col" :class="item.role === 'user' ? 'items-end' : 'items-start'">

                            <!-- Bubble Container -->
                            <div class="p-3.5 shadow-md leading-relaxed text-xs sm:text-sm break-words"
                                 :class="item.role === 'user'
                                    ? 'bg-gradient-to-br from-[#00746f] to-[#004442] text-white font-medium rounded-2xl rounded-tr-xs shadow-md shadow-emerald-950/40 border border-brand/40'
                                    : 'bg-card border border-edge rounded-2xl rounded-tl-xs text-ink'">

                                <!-- Formatted Content -->
                                <div class="whitespace-pre-line" x-html="formatMessage(item.text, item.role)"></div>

                                <!-- Dynamic Tactical Function Badge -->
                                <template x-if="item.functionCalled">
                                    <div class="mt-2.5 pt-2 border-t border-line flex items-center justify-between gap-2 text-[10px] font-mono">
                                        <div class="flex items-center gap-1.5"
                                             :class="{
                                                'text-emphasis': item.functionCalled === 'create_booking',
                                                'text-danger': item.functionCalled === 'cancel_booking',
                                                'text-info': item.functionCalled !== 'create_booking' && item.functionCalled !== 'cancel_booking'
                                             }">
                                            <span>⚡</span>
                                            <span class="font-bold uppercase" x-text="getFunctionLabel(item.functionCalled)"></span>
                                        </div>
                                        <span class="text-muted" x-text="item.functionCalled"></span>
                                    </div>
                                </template>
                            </div>

                            <!-- Meta Timestamp & Quick Copy -->
                            <div class="mt-1 flex items-center gap-2 text-[10px] font-mono text-muted px-1">
                                <span x-text="item.time || 'Baru saja'"></span>
                                <template x-if="item.role === 'assistant'">
                                    <button @click="copyText(item.text, index)"
                                            class="hover:text-emphasis transition-colors"
                                            :title="copiedIndex === index ? 'Tersalin!' : 'Salin pesan'">
                                        <span x-text="copiedIndex === index ? '✓ Tersalin' : 'Salin'"></span>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <!-- User Avatar -->
                        <template x-if="item.role === 'user'">
                            <div class="w-7 h-7 rounded-lg bg-brand border border-brand/50 text-white flex items-center justify-center flex-shrink-0 text-[10px] font-bold font-mono mt-1 shadow-sm">
                                {{ strtoupper(substr(auth()->user()?->name ?? 'User', 0, 1)) }}
                            </div>
                        </template>
                    </div>
                </template>

                <!-- Tactical Live Analyzing / Typing Bar -->
                <div x-show="isTyping" class="flex items-start gap-2.5">
                    <div class="w-7 h-7 rounded-lg bg-tint border border-brand/40 text-brand flex items-center justify-center flex-shrink-0 text-xs mt-1">
                        <svg class="w-3.5 h-3.5 text-emphasis" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <circle cx="12" cy="12" r="2"/>
                        </svg>
                    </div>
                    <div class="bg-card border border-edge rounded-2xl rounded-tl-xs p-3 shadow-sm flex items-center gap-3">
                        <span class="text-xs text-secondary font-mono">Menganalisis jadwal database</span>
                        <div class="flex items-center space-x-1">
                            <div class="w-1.5 h-1.5 bg-brand rounded-full animate-bounce"></div>
                            <div class="w-1.5 h-1.5 bg-brand rounded-full animate-bounce [animation-delay:0.15s]"></div>
                            <div class="w-1.5 h-1.5 bg-brand rounded-full animate-bounce [animation-delay:0.3s]"></div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Docked Input Terminal -->
            <div class="p-3 bg-card border-t border-line">
                <form @submit.prevent="sendMessage()" class="relative flex items-center">
                    <input type="text"
                           x-ref="chatInput"
                           x-model="inputMessage"
                           :disabled="isTyping"
                           placeholder="Ketik pertanyaan atau 'Pesan lapangan besok jam 19:00'..."
                           class="w-full bg-card border border-edge text-ink placeholder-muted rounded-xl pl-3.5 pr-20 py-2.5 text-xs sm:text-sm focus:outline-none focus:border-brand focus:ring-1 focus:ring-brand transition disabled:opacity-50">

                    <div class="absolute right-1.5 flex items-center gap-1">
                        <!-- Clear input button -->
                        <button type="button"
                                x-show="inputMessage.trim().length > 0"
                                @click="inputMessage = ''; $refs.chatInput.focus()"
                                class="p-1.5 text-muted hover:text-ink rounded-lg transition-colors">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <line x1="18" x2="6" y1="6" y2="18"/>
                                <line x1="6" x2="18" y1="6" y2="18"/>
                            </svg>
                        </button>

                        <!-- Send Button -->
                        <button type="submit"
                                :disabled="isTyping || !inputMessage.trim()"
                                class="p-2 bg-brand hover:bg-emphasis text-on-brand font-bold rounded-lg disabled:opacity-30 disabled:cursor-not-allowed shadow-sm transition-all duration-150 flex items-center justify-center">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                        </button>
                    </div>
                </form>

                <!-- Micro Footer Security Notice -->
                <div class="mt-1.5 flex items-center justify-between text-[10px] font-mono text-muted px-1">
                    <span class="flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-brand"></span>
                        Google Gemini 2.0 AI
                    </span>
                    <span>100% Anti Double-Booking</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Alpine Chatbot Logic -->
    <script>
        function kickflowChatbot() {
            return {
                isOpen: false,
                showTooltip: true,
                isTyping: false,
                inputMessage: '',
                messages: [],
                copiedIndex: null,
                sessionId: 'kf_' + Math.random().toString(36).substring(2, 10) + '_' + Date.now(),

                toggleChat() {
                    this.isOpen = !this.isOpen;
                    this.showTooltip = false;
                    if (this.isOpen) {
                        this.$nextTick(() => {
                            this.scrollToBottom();
                            if (this.$refs.chatInput) {
                                this.$refs.chatInput.focus();
                            }
                        });
                    }
                },

                clearChat() {
                    if (this.messages.length === 0) return;
                    if (confirm('Hapus seluruh riwayat percakapan sesi ini?')) {
                        this.messages = [];
                        this.sessionId = 'kf_' + Math.random().toString(36).substring(2, 10) + '_' + Date.now();
                    }
                },

                sendQuick(text) {
                    this.inputMessage = text;
                    this.sendMessage();
                },

                formatMessage(text, role = 'assistant') {
                    if (!text) return '';
                    // Escape basic HTML tags to avoid injection
                    let escaped = text
                        .replace(/&/g, '&amp;')
                        .replace(/</g, '&lt;')
                        .replace(/>/g, '&gt;');

                    if (role === 'user') {
                        // User message: keep bold text clean and bright white
                        escaped = escaped.replace(/\*\*(.*?)\*\*/g, '<strong class="text-white font-bold">$1</strong>');
                    } else {
                        // Assistant message: highlight bold keywords and booking ID badges
                        escaped = escaped.replace(/\*\*(.*?)\*\*/g, '<strong class="text-emphasis font-bold">$1</strong>');
                        escaped = escaped.replace(/(#KF-\d+)/g, '<span class="px-1.5 py-0.5 rounded bg-tint text-emphasis border border-brand/30 font-mono font-bold">$1</span>');
                    }

                    return escaped;
                },

                getFunctionLabel(fnName) {
                    switch(fnName) {
                        case 'create_booking':
                            return 'Reservasi Disimpan';
                        case 'cancel_booking':
                            return 'Pembatalan Diproses';
                        case 'check_field_availability':
                        case 'get_available_fields':
                            return 'Kueri Jadwal DB';
                        case 'get_booking_info':
                            return 'Kueri Data Tiket';
                        default:
                            return 'Eksekusi Database';
                    }
                },

                copyText(text, index) {
                    if (!navigator.clipboard) return;
                    navigator.clipboard.writeText(text).then(() => {
                        this.copiedIndex = index;
                        setTimeout(() => {
                            if (this.copiedIndex === index) this.copiedIndex = null;
                        }, 2000);
                    });
                },

                getCurrentTime() {
                    const now = new Date();
                    return now.getHours().toString().padStart(2, '0') + ':' + now.getMinutes().toString().padStart(2, '0') + ' WIB';
                },

                async sendMessage() {
                    const text = this.inputMessage.trim();
                    if (!text || this.isTyping) return;

                    // Push user message with time
                    this.messages.push({
                        role: 'user',
                        text: text,
                        time: this.getCurrentTime()
                    });
                    this.inputMessage = '';
                    this.isTyping = true;
                    this.$nextTick(() => this.scrollToBottom());

                    try {
                        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                        const res = await fetch('/api/chat', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': token
                            },
                            body: JSON.stringify({
                                message: text,
                                session_id: this.sessionId
                            })
                        });

                        const data = await res.json();

                        this.messages.push({
                            role: 'assistant',
                            text: data.reply || 'Maaf, saya tidak dapat memahami permintaan tersebut.',
                            functionCalled: data.function_called || null,
                            time: this.getCurrentTime()
                        });
                    } catch (err) {
                        console.error('Chat error:', err);
                        this.messages.push({
                            role: 'assistant',
                            text: 'Maaf, terjadi kendala koneksi ke server KickFlow. Silakan coba kembali sesaat lagi.',
                            functionCalled: null,
                            time: this.getCurrentTime()
                        });
                    } finally {
                        this.isTyping = false;
                        this.$nextTick(() => this.scrollToBottom());
                    }
                },

                scrollToBottom() {
                    const container = this.$refs.chatMessages;
                    if (container) {
                        container.scrollTop = container.scrollHeight;
                    }
                }
            }
        }
    </script>

    @stack('scripts')
</body>
</html>
