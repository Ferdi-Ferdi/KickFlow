@extends('layouts.app')

@section('title', 'Detail Pesanan #KF-' . str_pad($booking->id, 5, '0', STR_PAD_LEFT) . ' - Kasir KickFlow')

@section('content')
<!-- Header Banner (Hidden when printing) -->
<div class="page-heading on-teal bg-soft border-b border-line py-8 print:hidden">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 text-xs font-mono uppercase tracking-wider text-brand font-semibold mb-1">
                <span>[RECEIPT]</span>
                <span>KASIR & STRUK NOTA</span>
            </div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold tracking-tight text-ink">
                Detail Pesanan #KF-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}
            </h1>
            <p class="mt-1 text-xs text-secondary">
                Periksa data reservasi, proses konfirmasi pembayaran, dan cetak nota transaksi pelanggan.
            </p>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="window.print()"
                    class="px-3.5 py-2 bg-tint hover:bg-line border border-edge text-emphasis text-xs font-medium rounded-lg transition-colors flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="6 9 6 2 18 2 18 9"/>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                    <rect width="12" height="8" x="6" y="14"/>
                </svg>
                <span>Cetak Struk</span>
            </button>
            <a href="{{ route('admin.cashier.index') }}"
               class="px-3.5 py-2 bg-card hover:bg-tint border border-edge text-secondary text-xs font-medium rounded-lg transition-colors">
                ← Kembali ke Kasir
            </a>
        </div>
    </div>
</div>

<div class="print-container max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

    <!-- Action Bar for Cashier Operations (Hidden when printing) -->
    <div class="bg-card rounded-xl border border-edge p-4 shadow-sm flex flex-wrap items-center justify-between gap-4 print:hidden">
        <div>
            <span class="text-[10px] font-mono font-bold uppercase text-muted tracking-wider block">Status Transaksi Saat Ini</span>
            <div class="flex items-center gap-2 mt-1">
                @if($booking->status === 'pending')
                    <span class="px-2.5 py-1 rounded-md text-[10px] font-mono font-bold bg-warning/15 text-warning border border-warning/30">
                        ⏳ Menunggu Konfirmasi
                    </span>
                @elseif($booking->status === 'confirmed')
                    <span class="px-2.5 py-1 rounded-md text-[10px] font-mono font-bold bg-info/15 text-info border border-info/30">
                        ✅ Terkonfirmasi
                    </span>
                @elseif($booking->status === 'completed')
                    <span class="px-2.5 py-1 rounded-md text-[10px] font-mono font-bold bg-brand/15 text-emphasis border border-brand/30">
                        🏁 Selesai
                    </span>
                @elseif($booking->status === 'cancelled')
                    <span class="px-2.5 py-1 rounded-md text-[10px] font-mono font-bold bg-danger/15 text-danger border border-danger/30">
                        ❌ Dibatalkan
                    </span>
                @endif

                @if($booking->payment_status === 'paid')
                    <span class="px-2.5 py-1 rounded-md text-[10px] font-mono font-bold bg-brand/15 text-emphasis border border-brand/30">
                        ✓ Lunas
                    </span>
                @elseif($booking->payment_status === 'refunded')
                    <span class="px-2.5 py-1 rounded-md text-[10px] font-mono font-bold bg-info/15 text-info border border-info/30">
                        ↩ Refund
                    </span>
                @else
                    <span class="px-2.5 py-1 rounded-md text-[10px] font-mono font-bold bg-danger/15 text-danger border border-danger/30">
                        ✕ Belum Lunas
                    </span>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-2 flex-wrap">
            <!-- Konfirmasi Pesanan -->
            @if($booking->status === 'pending')
                <form method="POST" action="{{ route('admin.cashier.confirm', $booking) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="px-3.5 py-2 rounded-lg bg-info hover:bg-info-hover text-on-brand text-xs font-bold transition-colors flex items-center gap-1.5 shadow-sm">
                        <span>✓</span> Konfirmasi Pesanan
                    </button>
                </form>
            @endif

            <!-- Tandai Sudah Bayar -->
            @if($booking->payment_status === 'unpaid' && $booking->status !== 'cancelled')
                <form method="POST" action="{{ route('admin.cashier.mark-paid', $booking) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="px-3.5 py-2 rounded-lg bg-brand hover:bg-emphasis text-on-brand text-xs font-bold transition-colors flex items-center gap-1.5 shadow-sm">
                        <span>💵</span> Tandai Lunas
                    </button>
                </form>
            @endif

            <!-- Selesaikan Pesanan -->
            @if($booking->status === 'confirmed')
                <form method="POST" action="{{ route('admin.cashier.complete', $booking) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="px-3.5 py-2 rounded-lg bg-tint hover:bg-line border border-edge text-emphasis text-xs font-medium transition-colors flex items-center gap-1.5">
                        <span>🏁</span> Selesaikan Jadwal
                    </button>
                </form>
            @endif

            <!-- Batalkan Pesanan -->
            @if(!in_array($booking->status, ['completed', 'cancelled'], true))
                <form method="POST" action="{{ route('admin.cashier.cancel', $booking) }}" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan booking ini?')">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                            class="px-3 py-2 rounded-lg border border-danger/40 hover:bg-danger/10 text-danger text-xs font-medium transition-colors">
                        Batalkan
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Printable Receipt Card -->
    <div class="print-receipt bg-card rounded-xl border border-edge overflow-hidden text-ink">
        <!-- Receipt Header -->
        <div class="p-6 border-b border-line bg-soft flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-tint border border-edge flex items-center justify-center text-brand">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <circle cx="12" cy="12" r="2"/>
                    </svg>
                </div>
                <div>
                    <h2 class="font-display text-lg font-bold tracking-tight">Kick<span class="text-brand">Flow</span> Futsal Arena</h2>
                    <p class="text-xs text-secondary">Struk Resmi Pemesanan Lapangan</p>
                </div>
            </div>
            <div class="sm:text-right">
                <div class="text-[10px] font-mono uppercase tracking-wider text-muted">KODE BOOKING</div>
                <div class="text-xl font-mono font-bold text-emphasis">#KF-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</div>
                <div class="text-[11px] font-mono text-muted">Dibuat: {{ $booking->created_at->format('d/m/Y H:i') }} WIB</div>
            </div>
        </div>

        <!-- Receipt Body Details -->
        <div class="p-6 sm:p-8 space-y-6">
            <!-- Grid Pelanggan & Lapangan -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pb-6 border-b border-line">
                <!-- Pelanggan -->
                <div class="bg-soft rounded-lg p-4 border border-line">
                    <span class="text-[10px] font-mono uppercase tracking-wider text-muted block mb-2 font-bold">Informasi Pemesan</span>
                    <div class="space-y-1">
                        <div class="font-display font-bold text-sm text-ink">{{ $booking->user->name ?? 'Customer' }}</div>
                        <div class="text-xs text-secondary">{{ $booking->user->email ?? '-' }}</div>
                        <div class="text-xs text-secondary font-mono">{{ $booking->user->phone ?? 'Tidak ada nomor telepon' }}</div>
                    </div>
                </div>

                <!-- Lapangan -->
                <div class="bg-soft rounded-lg p-4 border border-line">
                    <span class="text-[10px] font-mono uppercase tracking-wider text-muted block mb-2 font-bold">Informasi Lapangan</span>
                    <div class="space-y-1">
                        <div class="font-display font-bold text-sm text-emphasis">{{ $booking->field->name ?? 'Lapangan Futsal' }}</div>
                        <div class="text-xs text-secondary">
                            Tipe: <span class="capitalize font-semibold text-ink">{{ $booking->field->type ?? 'Indoor' }}</span>
                        </div>
                        <div class="text-xs font-mono text-secondary">
                            Tarif: Rp {{ number_format($booking->field->price_per_hour ?? 0, 0, ',', '.') }} / jam
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detail Waktu Bermain -->
            <div class="space-y-2">
                <span class="text-[10px] font-mono uppercase tracking-wider text-muted block font-bold">Jadwal Reservasi</span>
                <div class="bg-soft rounded-lg p-4 border border-line grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <span class="text-[10px] font-mono text-muted block">Tanggal Main</span>
                        <div class="font-bold text-xs text-ink mt-0.5">
                            {{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('l, d F Y') }}
                        </div>
                    </div>
                    <div>
                        <span class="text-[10px] font-mono text-muted block">Jam Sewa</span>
                        <div class="font-mono font-bold text-xs text-emphasis mt-0.5">
                            {{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} WIB
                        </div>
                    </div>
                    <div>
                        <span class="text-[10px] font-mono text-muted block">Total Durasi</span>
                        <div class="font-mono font-bold text-xs text-ink mt-0.5">
                            {{ $booking->duration_hours }} Jam
                        </div>
                    </div>
                </div>
            </div>

            <!-- Catatan Pemesan -->
            @if($booking->notes)
                <div class="space-y-1">
                    <span class="text-[10px] font-mono uppercase tracking-wider text-muted block font-bold">Catatan Tambahan:</span>
                    <div class="bg-soft rounded-lg p-3 border border-line text-xs text-body">
                        {{ $booking->notes }}
                    </div>
                </div>
            @endif

            <!-- Rincian Biaya & Total -->
            <div class="bg-soft rounded-lg p-4 border border-line space-y-2 text-xs">
                <div class="flex justify-between items-center text-secondary">
                    <span>Sewa {{ $booking->field->name ?? 'Lapangan' }} ({{ $booking->duration_hours }} jam × Rp {{ number_format($booking->field->price_per_hour ?? 0, 0, ',', '.') }})</span>
                    <span class="font-mono font-semibold text-ink">Rp {{ number_format(($booking->field->price_per_hour ?? 0) * $booking->duration_hours, 0, ',', '.') }}</span>
                </div>
                @foreach($booking->addons as $addon)
                    <div class="flex justify-between items-center text-secondary">
                        <span>{{ $addon->name }} ({{ $addon->pivot->quantity }} × Rp {{ number_format($addon->pivot->unit_price, 0, ',', '.') }})</span>
                        <span class="font-mono font-semibold text-ink">Rp {{ number_format($addon->pivot->quantity * $addon->pivot->unit_price, 0, ',', '.') }}</span>
                    </div>
                @endforeach
                <div class="flex justify-between items-center text-secondary">
                    <span>Biaya Layanan & Administrasi</span>
                    <span class="font-mono text-emphasis font-medium">GRATIS (Rp 0)</span>
                </div>
                <div class="pt-3 border-t border-line flex justify-between items-center">
                    <span class="text-xs font-bold uppercase tracking-wider text-ink">TOTAL PEMBAYARAN</span>
                    <span class="font-mono text-xl font-bold text-emphasis">
                        Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Receipt Footer -->
        <div class="p-4 bg-soft border-t border-line text-center text-xs text-muted space-y-0.5">
            <p>Harap tiba 15 menit sebelum waktu pemesanan dimulai.</p>
            <p>Terima kasih telah mempercayakan KickFlow Futsal Arena sebagai arena bermain Anda!</p>
        </div>
    </div>
</div>
@endsection
