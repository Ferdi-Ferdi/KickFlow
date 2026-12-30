@extends('layouts.app')

@section('title', 'KickFlow - Booking Lapangan Futsal Online Real-Time')

@section('content')
<section class="arena-hero">
    <div class="hero-body on-teal">
        <div class="hero-copy">
            <!-- Tactical Pill Badge -->
            <div class="hero-label">
                <span class="w-2 h-2 rounded-full bg-brand animate-pulse"></span>
                <span>SISTEM RESERVASI RESMI KICKFLOW</span>
                <span class="text-edge">|</span>
                <span class="text-secondary">LIVE STATUS</span>
            </div>

            <!-- Main Heading -->
            <h1>
                Pesan Lapangan <br>Futsal Favoritmu
                <span>Tanpa Khawatir Bentrok Jadwal.</span>
            </h1>

            <!-- Subtitle -->
            <p class="text-base sm:text-lg text-secondary max-w-xl leading-relaxed">
                Sistem pemesanan cerdas dengan validasi ketersediaan per menit, proteksi ketat anti-double-booking, dan asisten AI Gemini untuk kemudahan reservasi tim Anda.
            </p>

            <!-- Tactical Quick Action / Direct CTAs -->
            <div class="hero-actions">
                <a href="{{ route('fields.index') }}"
                   class="px-6 py-3.5 bg-brand hover:bg-emphasis text-on-brand font-bold text-sm rounded-lg transition-colors flex items-center justify-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <circle cx="10.5" cy="10.5" r="7.5"/>
                        <path d="m16 16 5 5" stroke-linecap="round"/>
                    </svg>
                    <span>Cari & Pesan Lapangan</span>
                </a>

                @guest
                    <a href="{{ route('register') }}"
                       class="px-5 py-3.5 bg-card hover:bg-tint border border-edge text-ink font-semibold text-sm rounded-lg transition-colors flex items-center justify-center gap-2">
                        <span>Daftar Akun Baru</span>
                    </a>
                @else
                    <a href="{{ route('bookings.index') }}"
                       class="px-5 py-3.5 bg-card hover:bg-tint border border-edge text-body font-semibold text-sm rounded-lg transition-colors flex items-center justify-center gap-2">
                        <span>Riwayat Pemesanan</span>
                    </a>
                @endguest
            </div>

            <!-- Trust Points & Specs Strip -->
            <div class="hero-stats">
                <div>
                    <span class="block text-xl font-bold text-ink">5+</span>
                    <span class="text-muted">Lapangan Berstandar</span>
                </div>
                <div>
                    <span class="block text-xl font-bold text-brand">100%</span>
                    <span class="text-muted">Anti-Double Booking</span>
                </div>
                <div>
                    <span class="block text-xl font-bold text-info">24/7</span>
                    <span class="text-muted">AI Booking Assistant</span>
                </div>
            </div>
        </div>

    </div>
    <a class="jump-catalog" href="#katalog" aria-label="Lihat katalog lapangan">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 4v16m-7-7 7 7 7-7"/>
        </svg>
    </a>
</section>

<div class="arena-board on-light">
    <!-- Board Header -->
    <div class="flex items-center justify-between pb-4 border-b border-line">
        <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 rounded-full bg-brand"></span>
            <span class="font-display font-bold text-sm text-ink">Status Arena Hari Ini</span>
        </div>
        <span class="text-[11px] font-mono text-emphasis bg-brand/15 px-2 py-0.5 rounded border border-brand/30">
            {{ date('d M Y') }}
        </span>
    </div>

    <div class="arena-diagram">
        <svg viewBox="0 0 440 200" aria-hidden="true" fill="none" stroke="#d9fff5" stroke-linecap="round" stroke-linejoin="round">
            <g stroke-width="2" stroke-dasharray="5 6">
                <path d="M70 107Q98 40 169 68"/>
                <path d="M192 75Q256 154 339 71"/>
            </g>
            <g stroke-width="2.6">
                <path d="m161 58 9 10-13 4m170-1 13-1-1 13"/>
                <circle cx="64" cy="121" r="7" fill="#aff6df"/>
                <circle cx="181" cy="70" r="7" fill="#aff6df"/>
                <circle cx="352" cy="60" r="8" fill="#aff6df"/>
                <circle cx="352" cy="60" r="15" opacity=".6" stroke-width="1.5"/>
                <path d="m118 98 10 10m0-10-10 10m133-38 10 10m0-10-10 10m75 43 10 10m0-10-10 10" stroke="#fff"/>
            </g>
        </svg>
        <div>
            <span>KICKFLOW ARENA COMPLEX</span>
            <span>Indoor Taraflex & Rumput FIFA Standard</span>
        </div>
    </div>

    <!-- Real-time Quick Schedule Status -->
    <div class="arena-slots text-xs">
        <div class="flex items-center justify-between p-2.5 rounded-lg bg-soft border border-line">
            <div class="flex items-center gap-2">
                <span class="w-1.5 h-1.5 rounded-full bg-brand"></span>
                <span class="font-semibold text-ink">Lapangan Indoor VVIP</span>
            </div>
            <span class="text-[11px] text-brand font-mono">Slot Siang Kosong</span>
        </div>

        <div class="flex items-center justify-between p-2.5 rounded-lg bg-soft border border-line">
            <div class="flex items-center gap-2">
                <span class="w-1.5 h-1.5 rounded-full bg-brand"></span>
                <span class="font-semibold text-ink">Lapangan Sintetis Outdoor</span>
            </div>
            <span class="text-[11px] text-brand font-mono">Tersedia Sore & Malam</span>
        </div>

        <div class="flex items-center justify-between p-2.5 rounded-lg bg-soft border border-line">
            <div class="flex items-center gap-2">
                <span class="w-1.5 h-1.5 rounded-full bg-info"></span>
                <span class="font-semibold text-ink">Garuda Sport Arena</span>
            </div>
            <span class="text-[11px] text-info font-mono">Konfirmasi Cepat AI</span>
        </div>
    </div>

    <!-- Action Link -->
    <div class="mt-5 pt-4 border-t border-line">
        <a href="{{ route('fields.index') }}"
           class="w-full py-2.5 bg-tint hover:bg-line border border-edge text-emphasis font-medium text-xs rounded-lg transition-colors flex items-center justify-center gap-1.5">
            <span>Periksa Ketersediaan Semua Lapangan</span>
            <span>→</span>
        </a>
    </div>
</div>

<!-- Featured Fields Section (Diverse Layout - Dominant + Grid) -->
<section id="katalog" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-10 pb-4 border-b border-line">
        <div>
            <div class="inline-flex items-center gap-2 text-xs font-mono uppercase tracking-wider text-brand font-semibold">
                <span>[01]</span>
                <span>PILIHAN ARENA TERBAIK</span>
            </div>
            <h2 class="font-display text-2xl sm:text-3xl font-bold text-ink mt-1">
                Katalog Lapangan Futsal
            </h2>
        </div>
        <a href="{{ route('fields.index') }}"
           class="mt-3 md:mt-0 text-xs font-semibold text-brand hover:text-emphasis flex items-center gap-1.5 transition-colors">
            <span>Lihat Seluruh Lapangan</span>
            <span aria-hidden="true">→</span>
        </a>
    </div>

    <div id="assistant-intro"></div>

    <!-- Fields Grid -->
    <div class="venue-grid grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($fields as $index => $field)
            <div class="venue-card bg-card rounded-xl border border-edge hover:border-brand/50 transition-all duration-150 flex flex-col group overflow-hidden">

                <!-- Card Visual Header -->
                <div class="venue-media h-44 bg-soft border-b border-line relative flex items-center justify-center p-4">
                    @if($field->imageUrl())
                        <img src="{{ $field->imageUrl() }}" alt="{{ $field->name }}" class="absolute inset-0 w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#070b09]/65 to-transparent"></div>
                    @else
                        <div class="venue-pitch" aria-hidden="true"></div>
                    @endif

                    <!-- Type Badge -->
                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md text-[10px] font-mono font-bold uppercase tracking-wider {{ $field->type === 'indoor' ? 'bg-info/15 text-info border border-info/30' : 'bg-warning/15 text-warning border border-warning/30' }}">
                        {{ $field->type }}
                    </span>

                    <!-- Availability Badge -->
                    <span class="absolute top-3 right-3 px-2 py-0.5 rounded text-[10px] font-mono font-semibold bg-brand/15 text-emphasis border border-brand/30">
                        Tersedia
                    </span>
                </div>

                <!-- Card Content -->
                <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                    <div>
                        <h3 class="font-display text-lg font-bold text-ink group-hover:text-emphasis transition-colors">
                            {{ $field->name }}
                        </h3>
                        <p class="mt-1.5 text-xs text-secondary line-clamp-2 leading-relaxed">
                            {{ $field->description ?? 'Lapangan berstandar turnamen resmi dengan permukaan berkualitas prima, pencahayaan LED sorot profesional, dan sirkulasi optimal.' }}
                        </p>
                    </div>

                    <!-- Specs Pills -->
                    <div class="flex items-center gap-2 text-[11px] text-muted font-mono">
                        <span class="px-2 py-0.5 rounded bg-tint border border-edge">Futsal Standar</span>
                        <span class="px-2 py-0.5 rounded bg-tint border border-edge">Lampu LED</span>
                    </div>

                    <!-- Price & CTA -->
                    <div class="pt-3 border-t border-line flex items-center justify-between">
                        <div>
                            <span class="text-[10px] text-muted uppercase tracking-wider block">Tarif Sewa</span>
                            <span class="font-mono text-base font-bold text-emphasis">
                                Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}
                            </span>
                            <span class="text-[10px] text-muted">/jam</span>
                        </div>

                        <div class="flex items-center gap-1.5">
                            <a href="{{ route('fields.show', $field) }}"
                               class="px-3 py-2 bg-tint hover:bg-line border border-edge text-body font-medium text-xs rounded-lg transition-colors">
                                Detail
                            </a>
                            <a href="{{ route('bookings.create', ['field_id' => $field->id]) }}"
                               class="px-3.5 py-2 bg-brand hover:bg-emphasis text-on-brand font-bold text-xs rounded-lg transition-colors shadow-sm">
                                Pesan
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        @empty
            <div class="col-span-full text-center py-12 text-secondary bg-card rounded-xl border border-edge">
                Belum ada data lapangan futsal yang terdaftar saat ini.
            </div>
        @endforelse
    </div>
</section>

<!-- Why KickFlow Bento Section (Varied Card Hierarchy) -->
<section class="arena-benefits on-teal border-y border-line py-16 sm:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="max-w-2xl mb-12">
            <div class="inline-flex items-center gap-2 text-xs font-mono uppercase tracking-wider text-brand font-semibold">
                <span>[02]</span>
                <span>KEUNGGULAN SISTEM</span>
            </div>
            <h2 class="font-display text-2xl sm:text-3xl font-bold text-ink mt-1">
                Dirancang untuk Pertandingan Futsal Tanpa Masalah
            </h2>
            <p class="mt-2 text-sm text-secondary">
                Setiap komponen arsitektur KickFlow didedikasikan agar reservasi jadwal berjalan lancar tanpa kendala teknis.
            </p>
        </div>

        <!-- Bento Grid with 1 dominant cell + 3 supportive cells -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <!-- Cell 1 (Dominant 2 cols on md) -->
            <div class="on-light md:col-span-2 bg-card rounded-2xl border border-edge p-8 flex flex-col justify-between">
                <div>
                    <div class="w-10 h-10 rounded-lg bg-tint border border-edge text-brand flex items-center justify-center mb-4">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                    </div>
                    <span class="text-xs font-mono text-emphasis uppercase">Proteksi Ketat Database</span>
                    <h3 class="font-display text-xl sm:text-2xl font-bold text-ink mt-1">
                        Garansi 100% Bebas Jadwal Bentrok (Anti Double-Booking)
                    </h3>
                    <p class="mt-3 text-sm text-secondary leading-relaxed max-w-xl">
                        Kami menerapkan constraint database relasional tingkat atomik. Tidak ada celah bagi dua tim untuk memesan lapangan yang sama di jam yang identik, memberi rasa tenang bagi manajer tim dan pengelola venue.
                    </p>
                </div>

                <div class="mt-6 pt-6 border-t border-line flex flex-wrap gap-4 text-xs font-mono text-muted">
                    <span class="flex items-center gap-1.5 text-emphasis">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Unique Compound Key
                    </span>
                    <span class="flex items-center gap-1.5 text-emphasis">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        Verifikasi Transaksional
                    </span>
                </div>
            </div>

            <!-- Cell 2: Gemini AI Integration -->
            <div class="on-light bg-card rounded-2xl border border-edge p-8 flex flex-col justify-between">
                <div>
                    <div class="w-10 h-10 rounded-lg bg-tint border border-edge text-info flex items-center justify-center mb-4">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect width="16" height="12" x="4" y="8" rx="2"/>
                            <path d="M12 8V4H8"/>
                        </svg>
                    </div>
                    <span class="text-xs font-mono text-info uppercase">Gemini 2.0 Flash</span>
                    <h3 class="font-display text-lg font-bold text-ink mt-1">
                        Asisten AI Booking
                    </h3>
                    <p class="mt-2 text-xs text-secondary leading-relaxed">
                        Cukup ketik permintaan seperti <em>"Pesan lapangan Garuda besok jam 19"</em>, AI langsung memproses reservasi secara otomatis.
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-line">
                    <span class="text-[11px] font-mono text-info">Function Calling Active</span>
                </div>
            </div>

            <!-- Cell 3: Kasir & POS Cetak Struk -->
            <div class="on-light bg-card rounded-2xl border border-edge p-8 flex flex-col justify-between">
                <div>
                    <div class="w-10 h-10 rounded-lg bg-tint border border-edge text-warning flex items-center justify-center mb-4">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M6 2h12a2 2 0 0 1 2 2v18l-4-2-4 2-4-2-4 2V4a2 2 0 0 1 2-2z"/>
                        </svg>
                    </div>
                    <span class="text-xs font-mono text-warning uppercase">Point of Sale</span>
                    <h3 class="font-display text-lg font-bold text-ink mt-1">
                        Kasir & Struk Nota Resmi
                    </h3>
                    <p class="mt-2 text-xs text-secondary leading-relaxed">
                        Pengelola arena dapat memverifikasi pembayaran kasir di tempat dan mencetak struk nota resmi dalam satu klik.
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-line">
                    <span class="text-[11px] font-mono text-warning">Thermal Print Ready</span>
                </div>
            </div>

            <!-- Cell 4 (2 cols): Arena Standar Turnamen -->
            <div class="on-light md:col-span-2 bg-card rounded-2xl border border-edge p-8 flex flex-col justify-between">
                <div>
                    <div class="w-10 h-10 rounded-lg bg-tint border border-edge text-brand flex items-center justify-center mb-4">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                        </svg>
                    </div>
                    <span class="text-xs font-mono text-emphasis uppercase">Fasilitas Arena Unggulan</span>
                    <h3 class="font-display text-xl font-bold text-ink mt-1">
                        Permukaan Vinyl Taraflex & Rumput Monofilament
                    </h3>
                    <p class="mt-2 text-sm text-secondary leading-relaxed max-w-xl">
                        Setiap lapangan dirawat secara teratur dengan spesifikasi tinggi, meminimalkan risiko cedera dan memastikan pantulan bola sesuai standar liga resmi.
                    </p>
                </div>
                <div class="mt-6 pt-4 border-t border-line flex items-center gap-4 text-xs font-mono text-muted">
                    <span>LED Sorot 1000W</span>
                    <span>•</span>
                    <span>Kamar Mandi Bilas</span>
                    <span>•</span>
                    <span>Area Parkir Luas</span>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Simple 3-Step Process (Alur Pemesanan) -->
<section class="arena-steps max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
    <div class="text-center max-w-xl mx-auto mb-12">
        <div class="inline-flex items-center gap-2 text-xs font-mono uppercase tracking-wider text-brand font-semibold">
            <span>[03]</span>
            <span>ALUR PEMESANAN</span>
        </div>
        <h2 class="font-display text-2xl sm:text-3xl font-bold text-ink mt-1">
            Cara Reservasi dalam 3 Langkah
        </h2>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-card p-6 rounded-xl border border-edge relative">
            <span class="font-mono text-2xl font-bold text-brand mb-2 block">01</span>
            <h4 class="font-display font-bold text-base text-ink mb-2">Pilih Lapangan</h4>
            <p class="text-xs text-secondary leading-relaxed">
                Tentukan tipe lapangan (indoor vinyl atau outdoor sintetis) sesuai kebutuhan tim futsal Anda.
            </p>
        </div>

        <div class="bg-card p-6 rounded-xl border border-edge relative">
            <span class="font-mono text-2xl font-bold text-brand mb-2 block">02</span>
            <h4 class="font-display font-bold text-base text-ink mb-2">Tentukan Jadwal Main</h4>
            <p class="text-xs text-secondary leading-relaxed">
                Pilih tanggal dan jam bermain yang kosong. Sistem secara instan mengunci slot tersebut.
            </p>
        </div>

        <div class="bg-card p-6 rounded-xl border border-edge relative">
            <span class="font-mono text-2xl font-bold text-brand mb-2 block">03</span>
            <h4 class="font-display font-bold text-base text-ink mb-2">Konfirmasi & Tanding</h4>
            <p class="text-xs text-secondary leading-relaxed">
                Dapatkan nota tiket resmi booking Anda dan bawa tim untuk bertanding tepat waktu di arena.
            </p>
        </div>
    </div>
</section>

<!-- Final Call to Action -->
<section class="arena-cta on-teal border-t border-line py-14">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
        <h2 class="font-display text-2xl sm:text-3xl font-bold text-ink">
            Siap Bertanding Minggu Ini?
        </h2>
        <p class="text-sm text-secondary max-w-lg mx-auto">
            Amankan jadwal bermain tim Anda sekarang sebelum jam favorit terisi oleh tim lain.
        </p>
        <div class="pt-2">
            <a href="{{ route('fields.index') }}"
               class="inline-flex items-center gap-2 px-6 py-3.5 bg-brand hover:bg-emphasis text-on-brand font-bold text-sm rounded-lg transition-colors shadow-sm">
                <span>Pilih Lapangan & Booking Sekarang</span>
                <span>→</span>
            </a>
        </div>
    </div>
</section>
@endsection
