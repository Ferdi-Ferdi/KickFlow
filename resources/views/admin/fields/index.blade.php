@extends('layouts.app')

@section('title', 'Kelola Lapangan - Admin KickFlow')

@section('content')
<!-- Header Banner -->
<div class="page-heading on-teal bg-soft border-b border-line py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 text-xs font-mono uppercase tracking-wider text-brand font-semibold mb-1">
                <span>[VENUE MANAGEMENT]</span>
                <span>ADMIN PANEL</span>
            </div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold tracking-tight text-ink">Daftar Lapangan Futsal</h1>
            <p class="mt-1 text-xs text-secondary">
                Kelola master data lapangan, sesuaikan tarif per jam, dan pantau status ketersediaan venue.
            </p>
        </div>
        <div class="flex items-center gap-2.5">
            <a href="{{ route('admin.cashier.index') }}"
               class="px-3.5 py-2 bg-tint hover:bg-line border border-edge text-body text-xs font-medium rounded-lg transition-colors flex items-center gap-1.5">
                <span>Kasir & Pesanan</span>
            </a>
            <a href="{{ route('admin.fields.create') }}"
               class="px-4 py-2 bg-brand hover:bg-emphasis text-on-brand text-xs font-bold rounded-lg transition-colors shadow-sm flex items-center gap-1.5">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                <span>Tambah Lapangan</span>
            </a>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

    <!-- Filter & Search Bar -->
    <div class="bg-card rounded-xl p-4 border border-edge">
        <form method="GET" action="{{ route('admin.fields.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <!-- Search -->
            <div>
                <label for="search" class="block text-xs font-mono text-muted uppercase mb-1">Cari Nama Lapangan</label>
                <input type="text"
                       id="search"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Contoh: Garuda Sport..."
                       class="w-full bg-tint border border-edge rounded-lg px-3 py-2 text-xs text-ink placeholder-muted focus:outline-none focus:border-brand">
            </div>

            <!-- Filter Type -->
            <div>
                <label for="type" class="block text-xs font-mono text-muted uppercase mb-1">Tipe Lapangan</label>
                <select id="type" name="type"
                        class="w-full bg-tint border border-edge rounded-lg px-3 py-2 text-xs text-ink focus:outline-none focus:border-brand">
                    <option value="semua">Semua Tipe</option>
                    <option value="indoor" {{ request('type') === 'indoor' ? 'selected' : '' }}>Indoor</option>
                    <option value="outdoor" {{ request('type') === 'outdoor' ? 'selected' : '' }}>Outdoor</option>
                </select>
            </div>

            <!-- Filter Status -->
            <div>
                <label for="status" class="block text-xs font-mono text-muted uppercase mb-1">Status Lapangan</label>
                <select id="status" name="status"
                        class="w-full bg-tint border border-edge rounded-lg px-3 py-2 text-xs text-ink focus:outline-none focus:border-brand">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Non-aktif</option>
                </select>
            </div>

            <!-- Buttons -->
            <div class="flex items-end gap-2">
                <button type="submit"
                        class="flex-1 py-2 px-3 bg-tint hover:bg-line text-emphasis border border-edge text-xs font-bold rounded-lg transition-colors">
                    Terapkan Filter
                </button>
                @if(request()->hasAny(['search', 'type', 'status']))
                    <a href="{{ route('admin.fields.index') }}"
                       class="py-2 px-3 bg-card hover:bg-tint text-muted text-xs font-medium rounded-lg border border-edge transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Fields Table -->
    <div class="bg-card rounded-xl border border-edge overflow-hidden text-ink">
        <div class="p-4 sm:p-5 border-b border-line flex items-center justify-between">
            <div>
                <h3 class="font-display text-sm font-bold text-ink">Daftar Lapangan ({{ $fields->total() }})</h3>
                <p class="text-xs text-secondary">Total seluruh lapangan yang terdaftar dalam sistem KickFlow</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="record-table min-w-full divide-y divide-line text-xs">
                <thead class="bg-soft text-left text-[11px] font-mono text-muted uppercase tracking-wider">
                    <tr>
                        <th scope="col" class="px-5 py-3.5">Foto & Lapangan</th>
                        <th scope="col" class="px-5 py-3.5">Tipe</th>
                        <th scope="col" class="px-5 py-3.5">Tarif Sewa</th>
                        <th scope="col" class="px-5 py-3.5">Status</th>
                        <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @forelse($fields as $field)
                        <tr class="hover:bg-tint/60 transition-colors">
                            <!-- Nama & Info -->
                            <td data-label="Foto & Lapangan" class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-11 h-11 rounded-lg bg-tint border border-edge overflow-hidden flex-shrink-0 flex items-center justify-center text-brand">
                                        @if($field->image_path)
                                            <img src="{{ $field->imageUrl() }}" alt="{{ $field->name }}" class="w-full h-full object-cover">
                                        @else
                                            <svg class="w-6 h-6 text-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <circle cx="12" cy="12" r="10"/>
                                                <circle cx="12" cy="12" r="2"/>
                                            </svg>
                                        @endif
                                    </div>
                                    <div>
                                        <a href="{{ route('fields.show', $field) }}" target="_blank" class="font-display font-bold text-ink hover:text-emphasis transition-colors">
                                            {{ $field->name }}
                                        </a>
                                        <p class="text-[11px] text-muted line-clamp-1 max-w-sm mt-0.5">
                                            {{ $field->description ?? 'Tidak ada deskripsi' }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <!-- Tipe -->
                            <td data-label="Tipe" class="px-5 py-4">
                                @if($field->type === 'indoor')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[10px] font-mono font-bold bg-info/15 text-info border border-info/30">
                                        Indoor Vinyl
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[10px] font-mono font-bold bg-warning/15 text-warning border border-warning/30">
                                        Outdoor Sintetis
                                    </span>
                                @endif
                            </td>

                            <!-- Tarif -->
                            <td data-label="Tarif Sewa" class="px-5 py-4 font-mono font-bold text-emphasis">
                                <div>Rp {{ number_format($field->price_per_hour, 0, ',', '.') }}</div>
                                <span class="text-[10px] text-muted font-normal">/ jam</span>
                            </td>

                            <!-- Status -->
                            <td data-label="Status" class="px-5 py-4">
                                @if($field->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[10px] font-mono font-bold bg-brand/15 text-emphasis border border-brand/30">
                                        <span class="w-1.5 h-1.5 rounded-full bg-brand"></span> Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-[10px] font-mono font-bold bg-danger/15 text-danger border border-danger/30">
                                        <span class="w-1.5 h-1.5 rounded-full bg-danger"></span> Non-aktif
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td data-label="Aksi" class="px-5 py-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <!-- Toggle Status Button -->
                                    <form method="POST" action="{{ route('admin.fields.toggle-status', $field) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                                title="{{ $field->is_active ? 'Nonaktifkan Lapangan' : 'Aktifkan Lapangan' }}"
                                                class="p-2 rounded-lg border border-edge hover:border-brand text-secondary hover:text-emphasis bg-tint transition-colors">
                                            @if($field->is_active)
                                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <rect width="4" height="16" x="6" y="4"/>
                                                    <rect width="4" height="16" x="14" y="4"/>
                                                </svg>
                                            @else
                                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <polygon points="5 3 19 12 5 21 5 3"/>
                                                </svg>
                                            @endif
                                        </button>
                                    </form>

                                    <!-- Edit Button -->
                                    <a href="{{ route('admin.fields.edit', $field) }}"
                                       title="Edit Lapangan"
                                       class="p-2 rounded-lg border border-edge hover:border-info text-secondary hover:text-info bg-tint transition-colors">
                                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z"/>
                                        </svg>
                                    </a>

                                    <!-- Delete Button -->
                                    <form method="POST"
                                          action="{{ route('admin.fields.destroy', $field) }}"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus lapangan ini? Data yang terkait mungkin akan terpengaruh.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                title="Hapus Lapangan"
                                                class="p-2 rounded-lg border border-edge hover:border-danger text-muted hover:text-danger bg-tint transition-colors">
                                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M3 6h18M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-muted">
                                Belum ada lapangan yang sesuai dengan kriteria pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($fields->hasPages())
            <div class="p-4 border-t border-line">
                {{ $fields->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
