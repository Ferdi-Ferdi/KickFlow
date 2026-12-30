@extends('layouts.app')

@section('title', 'Riwayat Pemesanan - KickFlow')

@section('content')
<!-- Header Banner -->
<div class="page-heading on-teal bg-soft border-b border-line py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 text-xs font-mono uppercase tracking-wider text-brand font-semibold mb-1">
                <span>[BOOKINGS]</span>
                <span>CUSTOMER RESERVATION HISTORY</span>
            </div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold tracking-tight text-ink">Riwayat Pemesanan Saya</h1>
            <p class="mt-1 text-xs text-secondary">
                Pantau status konfirmasi, jadwal main, dan rincian tiket transaksi lapangan futsal Anda.
            </p>
        </div>
        <div>
            <a href="{{ route('fields.index') }}"
               class="inline-flex items-center gap-2 px-4 py-2.5 bg-brand hover:bg-emphasis text-on-brand font-bold text-xs rounded-lg transition-colors shadow-sm">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                <span>Pesan Lapangan Baru</span>
            </a>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    @if($bookings->isEmpty())
        <div class="bg-card rounded-xl border border-edge p-12 text-center max-w-lg mx-auto">
            <div class="w-14 h-14 bg-tint text-brand rounded-xl border border-edge flex items-center justify-center text-xl mx-auto mb-4">
                <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m4.93 4.93 4.24 4.24"/>
                    <path d="m14.83 9.17 4.24-4.24"/>
                    <circle cx="12" cy="12" r="2"/>
                </svg>
            </div>
            <h3 class="font-display text-lg font-bold text-ink">Belum Ada Pemesanan</h3>
            <p class="text-xs text-secondary mt-1.5 mb-6 leading-relaxed">
                Anda belum memiliki riwayat reservasi lapangan futsal. Pilih arena terbaik dan tentukan jadwal tanding tim Anda sekarang.
            </p>
            <a href="{{ route('fields.index') }}"
               class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-brand hover:bg-emphasis text-on-brand font-bold text-xs rounded-lg transition-colors">
                <span>Jelajahi Lapangan Futsal</span>
                <span aria-hidden="true">→</span>
            </a>
        </div>
    @else
        <div class="bg-card rounded-xl border border-edge overflow-hidden">
            <div class="overflow-x-auto">
                <table class="record-table min-w-full divide-y divide-line">
                    <thead class="bg-soft text-left text-[11px] font-mono text-muted uppercase tracking-wider">
                        <tr>
                            <th scope="col" class="px-5 py-3.5">No. Booking</th>
                            <th scope="col" class="px-5 py-3.5">Lapangan</th>
                            <th scope="col" class="px-5 py-3.5">Jadwal Tanding</th>
                            <th scope="col" class="px-5 py-3.5">Durasi</th>
                            <th scope="col" class="px-5 py-3.5">Total Biaya</th>
                            <th scope="col" class="px-5 py-3.5">Status Booking</th>
                            <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line text-xs">
                        @foreach($bookings as $booking)
                            <tr class="hover:bg-tint/60 transition-colors">
                                <td data-label="No. Booking" class="px-5 py-4 whitespace-nowrap font-mono font-semibold text-body">
                                    #KF-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}
                                </td>
                                <td data-label="Lapangan" class="px-5 py-4 whitespace-nowrap">
                                    <div class="font-display font-bold text-ink">{{ $booking->field->name ?? 'Lapangan Tidak Ditemukan' }}</div>
                                    <div class="text-[11px] font-mono text-muted capitalize">{{ $booking->field->type ?? '-' }}</div>
                                </td>
                                <td data-label="Jadwal Tanding" class="px-5 py-4 whitespace-nowrap">
                                    <div class="font-medium text-ink">
                                        {{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('l, d F Y') }}
                                    </div>
                                    <div class="text-[11px] font-mono text-emphasis">
                                        {{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} WIB
                                    </div>
                                </td>
                                <td data-label="Durasi" class="px-5 py-4 whitespace-nowrap font-mono text-body">
                                    {{ $booking->duration_hours }} Jam
                                </td>
                                <td data-label="Total Biaya" class="px-5 py-4 whitespace-nowrap font-mono font-bold text-emphasis">
                                    Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                </td>
                                <td data-label="Status Booking" class="px-5 py-4 whitespace-nowrap">
                                    @if($booking->status === 'pending')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-mono font-bold bg-warning/15 text-warning border border-warning/30">
                                            ⏳ Menunggu Konfirmasi
                                        </span>
                                    @elseif($booking->status === 'confirmed')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-mono font-bold bg-brand/15 text-emphasis border border-brand/30">
                                            ✅ Terkonfirmasi
                                        </span>
                                    @elseif($booking->status === 'cancelled')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-mono font-bold bg-danger/15 text-danger border border-danger/30">
                                            ❌ Dibatalkan
                                        </span>
                                    @elseif($booking->status === 'completed')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-md text-[10px] font-mono font-bold bg-info/15 text-info border border-info/30">
                                            🏆 Selesai
                                        </span>
                                    @endif
                                </td>
                                <td data-label="Aksi" class="px-5 py-4 whitespace-nowrap text-right space-x-1.5">
                                    <a href="{{ route('bookings.show', $booking) }}"
                                       class="inline-block px-3 py-1.5 bg-tint hover:bg-line border border-edge text-body text-xs font-medium rounded-lg transition-colors">
                                        Detail
                                    </a>

                                    @if($booking->status === 'pending')
                                        <form method="POST" action="{{ route('bookings.cancel', $booking) }}" class="inline-block" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan booking ini?');">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="px-3 py-1.5 bg-alert hover:bg-alert-hover text-danger border border-danger/30 text-xs font-medium rounded-lg transition-colors">
                                                Batalkan
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($bookings->hasPages())
                <div class="px-5 py-3.5 border-t border-line">
                    {{ $bookings->links() }}
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
