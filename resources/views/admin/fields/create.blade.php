@extends('layouts.app')

@section('title', 'Tambah Lapangan Baru - Admin KickFlow')

@section('content')
<!-- Header Banner -->
<div class="page-heading on-teal bg-soft border-b border-line py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center gap-2 text-xs font-mono uppercase tracking-wider text-brand font-semibold mb-1">
                <span>[MASTER DATA]</span>
                <span>VENUE REGISTRATION</span>
            </div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold tracking-tight text-ink">Tambah Lapangan Baru</h1>
            <p class="mt-1 text-xs text-secondary">
                Daftarkan arena atau lapangan futsal baru untuk disewakan kepada pengguna KickFlow.
            </p>
        </div>
        <div>
            <a href="{{ route('admin.fields.index') }}"
               class="px-3.5 py-2 bg-tint hover:bg-line border border-edge text-body text-xs font-medium rounded-lg transition-colors inline-flex items-center gap-1.5">
                ← Kembali ke Daftar
            </a>
        </div>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-card rounded-xl border border-edge p-6 sm:p-8 text-ink">
        <form method="POST" action="{{ route('admin.fields.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Nama Lapangan -->
            <div>
                <label for="name" class="block text-xs font-mono uppercase tracking-wider text-secondary mb-2 font-semibold">
                    Nama Lapangan <span class="text-danger">*</span>
                </label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       required
                       placeholder="Contoh: Arena Futsal Garuda Court 1"
                       class="w-full bg-tint border @error('name') border-danger @else border-edge @enderror rounded-lg px-3.5 py-2.5 text-sm text-ink placeholder-muted focus:outline-none focus:border-brand transition-colors">
                @error('name')
                    <p class="mt-1.5 text-xs text-danger font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Grid 2 Kolom: Tipe & Harga per Jam -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <!-- Tipe Lapangan -->
                <div>
                    <label for="type" class="block text-xs font-mono uppercase tracking-wider text-secondary mb-2 font-semibold">
                        Tipe Lapangan <span class="text-danger">*</span>
                    </label>
                    <select id="type"
                            name="type"
                            required
                            class="w-full bg-tint border @error('type') border-danger @else border-edge @enderror rounded-lg px-3.5 py-2.5 text-sm text-ink focus:outline-none focus:border-brand transition-colors">
                        <option value="">Pilih Tipe Lapangan</option>
                        <option value="indoor" {{ old('type') === 'indoor' ? 'selected' : '' }}>Indoor (Dalam Ruangan)</option>
                        <option value="outdoor" {{ old('type') === 'outdoor' ? 'selected' : '' }}>Outdoor (Luar Ruangan)</option>
                    </select>
                    @error('type')
                        <p class="mt-1.5 text-xs text-danger font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tarif per Jam -->
                <div>
                    <label for="price_per_hour" class="block text-xs font-mono uppercase tracking-wider text-secondary mb-2 font-semibold">
                        Tarif Sewa per Jam (Rp) <span class="text-danger">*</span>
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-mono text-muted">Rp</span>
                        <input type="number"
                               id="price_per_hour"
                               name="price_per_hour"
                               value="{{ old('price_per_hour') }}"
                               required
                               min="10000"
                               step="1000"
                               placeholder="150000"
                               class="w-full bg-tint border @error('price_per_hour') border-danger @else border-edge @enderror rounded-lg pl-10 pr-3.5 py-2.5 text-sm text-ink font-mono placeholder-muted focus:outline-none focus:border-brand transition-colors">
                    </div>
                    @error('price_per_hour')
                        <p class="mt-1.5 text-xs text-danger font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="description" class="block text-xs font-mono uppercase tracking-wider text-secondary mb-2 font-semibold">
                    Deskripsi & Fasilitas Lapangan
                </label>
                <textarea id="description"
                          name="description"
                          rows="4"
                          placeholder="Jelaskan jenis lantai (rumput sintetis, vinyl, interlock), fasilitas pencahayaan LED, ruang ganti, tribun penonton, atau area parkir..."
                          class="w-full bg-tint border @error('description') border-danger @else border-edge @enderror rounded-lg p-3.5 text-sm text-ink placeholder-muted focus:outline-none focus:border-brand transition-colors">{{ old('description') }}</textarea>
                @error('description')
                    <p class="mt-1.5 text-xs text-danger font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Upload Foto Lapangan -->
            <div>
                <label for="image" class="block text-xs font-mono uppercase tracking-wider text-secondary mb-2 font-semibold">
                    Foto Lapangan (Opsional)
                </label>
                <div class="flex items-center gap-4">
                    <input type="file"
                           id="image"
                           name="image"
                           accept="image/jpeg,image/png,image/webp,image/jpg"
                           class="w-full bg-tint border @error('image') border-danger @else border-edge @enderror rounded-lg p-2 text-xs text-body file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-bold file:bg-brand file:text-on-brand hover:file:bg-emphasis file:cursor-pointer transition">
                </div>
                <span class="text-[11px] text-muted block mt-1.5">Format file: JPG, PNG, WebP. Maksimal 2MB.</span>
                @error('image')
                    <p class="mt-1.5 text-xs text-danger font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Status Aktif Checkbox -->
            <div class="pt-2">
                <label class="relative flex items-center gap-3 cursor-pointer select-none">
                    <input type="checkbox"
                           name="is_active"
                           value="1"
                           {{ old('is_active', '1') == '1' ? 'checked' : '' }}
                           class="w-4 h-4 rounded bg-tint border-edge text-brand focus:ring-brand">
                    <div>
                        <span class="text-sm font-bold text-ink">Aktifkan Lapangan Sekarang</span>
                        <p class="text-xs text-secondary">Lapangan yang aktif akan langsung muncul di katalog dan dapat dipesan oleh pelanggan.</p>
                    </div>
                </label>
            </div>

            <!-- Tombol Aksi -->
            <div class="pt-6 border-t border-line flex items-center justify-end gap-3">
                <a href="{{ route('admin.fields.index') }}"
                   class="px-4 py-2 rounded-lg border border-edge text-xs font-medium text-secondary hover:text-ink hover:bg-tint transition-colors">
                    Batal
                </a>
                <button type="submit"
                        class="px-5 py-2 rounded-lg bg-brand hover:bg-emphasis text-on-brand text-xs font-bold transition-colors shadow-sm">
                    Simpan Lapangan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
