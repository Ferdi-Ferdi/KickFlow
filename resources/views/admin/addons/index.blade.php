@extends('layouts.app')

@section('title', 'Item Tambahan Booking - Admin KickFlow')

@section('content')
<div class="page-heading on-teal bg-soft border-b border-line py-8">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="text-xs font-mono uppercase tracking-wider text-brand font-semibold mb-1">[BOOKING ADD-ONS]</div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold tracking-tight text-ink">Item Tambahan Booking</h1>
            <p class="mt-1 text-xs text-secondary">Kelola rompi, minuman, dan kebutuhan tambahan customer.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.fields.index') }}" class="px-3.5 py-2 bg-tint hover:bg-line border border-edge text-body text-xs font-medium rounded-lg transition-colors">Kelola Lapangan</a>
            <a href="{{ route('admin.addons.create') }}" class="px-4 py-2 bg-brand hover:bg-emphasis text-on-brand text-xs font-bold rounded-lg transition-colors">+ Tambah Item</a>
        </div>
    </div>
</div>

<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-card rounded-xl border border-edge overflow-hidden text-ink">
        <table class="record-table min-w-full divide-y divide-line text-xs">
            <thead class="bg-soft text-left text-[11px] font-mono text-muted uppercase tracking-wider">
                <tr>
                    <th scope="col" class="px-5 py-3.5">Item</th>
                    <th scope="col" class="px-5 py-3.5">Harga</th>
                    <th scope="col" class="px-5 py-3.5">Status</th>
                    <th scope="col" class="px-5 py-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-line">
                @forelse($addons as $addon)
                    <tr class="hover:bg-tint/60 transition-colors">
                        <td data-label="Item" class="px-5 py-4 font-display font-bold text-ink">{{ $addon->name }}</td>
                        <td data-label="Harga" class="px-5 py-4 font-mono font-bold text-emphasis">Rp {{ number_format($addon->price, 0, ',', '.') }}</td>
                        <td data-label="Status" class="px-5 py-4">
                            <span class="px-2.5 py-1 rounded-md text-[10px] font-mono font-bold {{ $addon->is_active ? 'bg-brand/15 text-emphasis border border-brand/30' : 'bg-danger/15 text-danger border border-danger/30' }}">{{ $addon->is_active ? 'Aktif' : 'Non-aktif' }}</span>
                        </td>
                        <td data-label="Aksi" class="px-5 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.addons.edit', $addon) }}" class="px-3 py-1.5 rounded-lg bg-tint hover:bg-line border border-edge text-info text-xs font-medium transition-colors">Edit</a>
                                <form method="POST" action="{{ route('admin.addons.destroy', $addon) }}" onsubmit="return confirm('Hapus item {{ $addon->name }}?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 rounded-lg border border-danger/40 hover:bg-danger/10 text-danger text-xs font-medium transition-colors">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-10 text-center text-muted">Belum ada item tambahan. Tambahkan rompi, minuman, atau kebutuhan lain.</td></tr>
                @endforelse
            </tbody>
        </table>
        @if($addons->hasPages())
            <div class="p-4 border-t border-line">{{ $addons->links() }}</div>
        @endif
    </div>
</div>
@endsection
