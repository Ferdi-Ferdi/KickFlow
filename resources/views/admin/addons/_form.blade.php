<div>
    <label for="name" class="block text-xs font-mono uppercase tracking-wider text-secondary mb-2 font-semibold">Nama Item <span class="text-danger">*</span></label>
    <input type="text" id="name" name="name" value="{{ old('name', $addon?->name) }}" required placeholder="Contoh: Rompi Tim atau Air Mineral" class="w-full bg-tint border @error('name') border-danger @else border-edge @enderror rounded-lg px-3.5 py-2.5 text-sm text-ink placeholder-muted focus:outline-none focus:border-brand">
    @error('name')
        <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
    @enderror
</div>

<div>
    <label for="price" class="block text-xs font-mono uppercase tracking-wider text-secondary mb-2 font-semibold">Harga per Item (Rp) <span class="text-danger">*</span></label>
    <div class="relative">
        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs font-mono text-muted">Rp</span>
        <input type="number" id="price" name="price" value="{{ old('price', $addon ? (int) $addon->price : null) }}" required min="0" step="500" placeholder="15000" class="w-full bg-tint border @error('price') border-danger @else border-edge @enderror rounded-lg pl-10 pr-3.5 py-2.5 text-sm font-mono text-ink placeholder-muted focus:outline-none focus:border-brand">
    </div>
    @error('price')
        <p class="mt-1.5 text-xs text-danger">{{ $message }}</p>
    @enderror
</div>

<label class="flex items-center gap-3 cursor-pointer select-none">
    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $addon?->is_active ?? true) ? 'checked' : '' }} class="w-4 h-4 rounded bg-tint border-edge text-brand focus:ring-brand">
    <span>
        <span class="block text-sm font-bold text-ink">Item Aktif</span>
        <span class="block text-xs text-secondary">Customer dapat memilih item ini saat membuat booking.</span>
    </span>
</label>
