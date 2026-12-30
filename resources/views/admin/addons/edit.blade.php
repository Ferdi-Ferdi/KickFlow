@extends('layouts.app')

@section('title', 'Edit Item Tambahan - Admin KickFlow')

@section('content')
<div class="page-heading on-teal bg-soft border-b border-line py-8">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
        <div>
            <div class="text-xs font-mono uppercase tracking-wider text-brand font-semibold mb-1">[BOOKING ADD-ONS]</div>
            <h1 class="font-display text-2xl font-bold tracking-tight text-ink">Edit Item Tambahan</h1>
            <p class="mt-1 text-xs text-secondary">Perbarui nama, harga, atau status ketersediaan item.</p>
        </div>
        <a href="{{ route('admin.addons.index') }}" class="px-3.5 py-2 bg-tint hover:bg-line border border-edge text-body text-xs font-medium rounded-lg transition-colors">← Kembali</a>
    </div>
</div>

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-card rounded-xl border border-edge p-6 sm:p-8 text-ink">
        <form method="POST" action="{{ route('admin.addons.update', $addon) }}" class="space-y-6">
            @csrf
            @method('PUT')
            @include('admin.addons._form')
            <div class="pt-6 border-t border-line flex justify-end gap-3">
                <a href="{{ route('admin.addons.index') }}" class="px-4 py-2 rounded-lg border border-edge text-xs font-medium text-secondary hover:text-ink hover:bg-tint transition-colors">Batal</a>
                <button type="submit" class="px-5 py-2 rounded-lg bg-brand hover:bg-emphasis text-on-brand text-xs font-bold transition-colors">Perbarui Item</button>
            </div>
        </form>
    </div>
</div>
@endsection
