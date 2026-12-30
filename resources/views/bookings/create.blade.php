@extends('layouts.app')

@section('title', 'Pemesanan Lapangan - KickFlow')

@section('content')
<!-- Header Banner -->
<div class="page-heading on-teal bg-soft border-b border-line py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="inline-flex items-center gap-2 text-xs font-mono uppercase tracking-wider text-brand font-semibold mb-2">
            <span>[RESERVATION]</span>
            <span>FORMULIR BOOKING RESMI</span>
        </div>
        <h1 class="font-display text-2xl sm:text-3xl font-bold tracking-tight text-ink">Formulir Pemesanan Lapangan</h1>
        <p class="mt-1 text-xs text-secondary">
            Isi detail reservasi jadwal tanding Anda. Sistem akan memvalidasi slot secara otomatis untuk mencegah bentrok jadwal.
        </p>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-card rounded-xl border border-edge p-6 sm:p-8 text-ink"
         x-data="bookingForm({
            fields: {{ json_encode($fields) }},
            selectedFieldId: '{{ old('field_id', $field?->id ?? ($fields->first()?->id ?? '')) }}',
            duration: {{ old('duration_hours', 1) }},
            paymentMethod: '{{ old('payment_method', 'qris') }}',
            addons: {{ json_encode($addons) }},
            addonQuantities: {{ json_encode(old('addons', [])) }}
         })">

        <form method="POST" action="{{ route('bookings.store') }}" class="space-y-6">
            @csrf

            <!-- Field Selection -->
            <div>
                <label for="field_id" class="block text-xs font-mono uppercase tracking-wider text-secondary mb-2 font-semibold">
                    Pilih Lapangan Futsal <span class="text-danger">*</span>
                </label>
                <select name="field_id"
                        id="field_id"
                        x-model="selectedFieldId"
                        class="w-full bg-tint border border-edge text-ink rounded-lg px-3.5 py-2.5 text-sm focus:ring-1 focus:ring-brand focus:border-brand focus:outline-none transition-colors">
                    <template x-for="f in fields" :key="f.id">
                        <option :value="f.id" x-text="f.name + ' (' + f.type.toUpperCase() + ') - Rp ' + Number(f.price_per_hour).toLocaleString('id-ID') + '/jam'"></option>
                    </template>
                </select>
                @error('field_id')
                    <p class="text-xs text-danger mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Date and Start Time Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <!-- Date -->
                <div>
                    <label for="booking_date" class="block text-xs font-mono uppercase tracking-wider text-secondary mb-2 font-semibold">
                        Tanggal Bermain <span class="text-danger">*</span>
                    </label>
                    <input type="date"
                           name="booking_date"
                           id="booking_date"
                           min="{{ date('Y-m-d') }}"
                           value="{{ old('booking_date', $date ?? date('Y-m-d')) }}"
                           required
                           class="w-full bg-tint border border-edge text-ink font-mono text-sm rounded-lg px-3.5 py-2.5 focus:ring-1 focus:ring-brand focus:border-brand focus:outline-none transition-colors">
                    @error('booking_date')
                        <p class="text-xs text-danger mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Start Time -->
                <div>
                    <label for="start_time" class="block text-xs font-mono uppercase tracking-wider text-secondary mb-2 font-semibold">
                        Jam Mulai <span class="text-danger">*</span>
                    </label>
                    <select name="start_time"
                            id="start_time"
                            required
                            class="w-full bg-tint border border-edge text-ink font-mono text-sm rounded-lg px-3.5 py-2.5 focus:ring-1 focus:ring-brand focus:border-brand focus:outline-none transition-colors">
                        @php
                            $selectedTime = old('start_time', $startTime ?? '08:00');
                        @endphp
                        @for($hour = 7; $hour <= 22; $hour++)
                            @php
                                $formattedHour = sprintf('%02d:00', $hour);
                            @endphp
                            <option value="{{ $formattedHour }}" {{ $selectedTime === $formattedHour ? 'selected' : '' }}>
                                {{ $formattedHour }} WIB
                            </option>
                        @endfor
                    </select>
                    @error('start_time')
                        <p class="text-xs text-danger mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Duration Selection -->
            <div>
                <label class="block text-xs font-mono uppercase tracking-wider text-secondary mb-2 font-semibold">
                    Durasi Sewa <span class="text-danger">*</span>
                </label>
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                    <label class="border rounded-lg p-3 text-center cursor-pointer transition-colors"
                           :class="duration == 1 ? 'border-brand bg-tint text-emphasis font-bold' : 'border-edge bg-soft text-secondary hover:border-strong'">
                        <input type="radio" name="duration_hours" value="1" x-model="duration" class="sr-only">
                        <span class="block text-sm font-mono">1 Jam</span>
                    </label>
                    <label class="border rounded-lg p-3 text-center cursor-pointer transition-colors"
                           :class="duration == 2 ? 'border-brand bg-tint text-emphasis font-bold' : 'border-edge bg-soft text-secondary hover:border-strong'">
                        <input type="radio" name="duration_hours" value="2" x-model="duration" class="sr-only">
                        <span class="block text-sm font-mono">2 Jam</span>
                    </label>
                    <label class="border rounded-lg p-3 text-center cursor-pointer transition-colors"
                           :class="duration == 3 ? 'border-brand bg-tint text-emphasis font-bold' : 'border-edge bg-soft text-secondary hover:border-strong'">
                        <input type="radio" name="duration_hours" value="3" x-model="duration" class="sr-only">
                        <span class="block text-sm font-mono">3 Jam</span>
                    </label>
                    <label class="border rounded-lg p-3 text-center cursor-pointer transition-colors"
                           :class="duration == 4 ? 'border-brand bg-tint text-emphasis font-bold' : 'border-edge bg-soft text-secondary hover:border-strong'">
                        <input type="radio" name="duration_hours" value="4" x-model="duration" class="sr-only">
                        <span class="block text-sm font-mono">4 Jam</span>
                    </label>
                </div>
                @error('duration_hours')
                    <p class="text-xs text-danger mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Booking Add-ons -->
            @if($addons->isNotEmpty())
                <div>
                    <div class="flex items-end justify-between gap-4 mb-2">
                        <div>
                            <label class="block text-xs font-mono uppercase tracking-wider text-secondary font-semibold">Item Tambahan</label>
                            <p class="mt-1 text-xs text-muted">Opsional. Jumlah dan harga masuk ke total booking.</p>
                        </div>
                    </div>
                    <div class="divide-y divide-line rounded-lg border border-edge bg-soft">
                        @foreach($addons as $addon)
                            <div class="flex items-center justify-between gap-4 p-3.5">
                                <div>
                                    <p class="text-sm font-semibold text-ink">{{ $addon->name }}</p>
                                    <p class="mt-0.5 text-xs font-mono text-emphasis">Rp {{ number_format($addon->price, 0, ',', '.') }} / item</p>
                                </div>
                                <label class="flex items-center gap-2 text-xs text-secondary" for="addon_{{ $addon->id }}">
                                    Jumlah
                                    <input type="number"
                                           id="addon_{{ $addon->id }}"
                                           name="addons[{{ $addon->id }}]"
                                           min="0"
                                           max="99"
                                           x-model.number="addonQuantities[{{ $addon->id }}]"
                                           class="w-16 rounded-md border border-edge bg-tint px-2 py-1.5 text-center font-mono text-sm text-ink focus:border-brand focus:outline-none">
                                </label>
                            </div>
                        @endforeach
                    </div>
                    @error('addons')
                        <p class="mt-1 text-xs text-danger">{{ $message }}</p>
                    @enderror
                </div>
            @endif

            <!-- Payment Method -->
            <div>
                <label class="block text-xs font-mono uppercase tracking-wider text-secondary mb-2 font-semibold">
                    Metode Pembayaran <span class="text-danger">*</span>
                </label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="border rounded-lg p-4 cursor-pointer transition-colors"
                           :class="paymentMethod === 'qris' ? 'border-brand bg-tint' : 'border-edge bg-soft hover:border-strong'">
                        <input type="radio" name="payment_method" value="qris" x-model="paymentMethod" class="sr-only">
                        <span class="block text-sm font-bold text-emphasis">QRIS</span>
                        <span class="block mt-1 text-xs text-secondary">Scan QR. Booking otomatis terkonfirmasi setelah pembayaran Midtrans sukses.</span>
                    </label>
                    <label class="border rounded-lg p-4 cursor-pointer transition-colors"
                           :class="paymentMethod === 'cash' ? 'border-brand bg-tint' : 'border-edge bg-soft hover:border-strong'">
                        <input type="radio" name="payment_method" value="cash" x-model="paymentMethod" class="sr-only">
                        <span class="block text-sm font-bold text-ink">Bayar di Tempat</span>
                        <span class="block mt-1 text-xs text-secondary">Bayar ke kasir saat datang. Booking menunggu konfirmasi admin.</span>
                    </label>
                </div>
                @error('payment_method')
                    <p class="text-xs text-danger mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Notes -->
            <div>
                <label for="notes" class="block text-xs font-mono uppercase tracking-wider text-secondary mb-2 font-semibold">
                    Catatan Tambahan (Opsional)
                </label>
                <textarea name="notes"
                          id="notes"
                          rows="3"
                          placeholder="Contoh: Butuh 2 set rompi tim dan bola futsal tambahan..."
                          class="w-full bg-tint border border-edge text-ink placeholder-muted rounded-lg px-3.5 py-2.5 text-sm focus:ring-1 focus:ring-brand focus:border-brand focus:outline-none transition-colors">{{ old('notes') }}</textarea>
                @error('notes')
                    <p class="text-xs text-danger mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Price Summary Box -->
            <div class="bg-soft rounded-lg p-5 border border-line space-y-2.5">
                <div class="flex justify-between items-center text-xs text-secondary">
                    <span>Tarif Lapangan / Jam</span>
                    <span class="font-mono text-body" x-text="'Rp ' + getPricePerHour().toLocaleString('id-ID')"></span>
                </div>
                <div class="flex justify-between items-center text-xs text-secondary">
                    <span>Durasi Pertandingan</span>
                    <span class="font-mono text-body" x-text="duration + ' Jam'"></span>
                </div>
                <template x-if="getAddonTotal() > 0">
                    <div class="flex justify-between items-center text-xs text-secondary">
                        <span>Item Tambahan</span>
                        <span class="font-mono text-body" x-text="'Rp ' + getAddonTotal().toLocaleString('id-ID')"></span>
                    </div>
                </template>
                <div class="h-px bg-line my-2"></div>
                <div class="flex justify-between items-center">
                    <span class="text-xs font-bold uppercase tracking-wider text-ink">Total Biaya Reservasi</span>
                    <span class="font-mono text-xl font-bold text-emphasis" x-text="'Rp ' + getTotalPrice().toLocaleString('id-ID')"></span>
                </div>
            </div>

            <!-- Security Assurance Note -->
            <div class="flex items-start gap-3 p-3.5 rounded-lg bg-soft border border-info/30 text-xs text-info">
                <svg class="w-4 h-4 flex-shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                </svg>
                <span class="leading-relaxed text-body">
                    <strong class="text-info">Proteksi Jadwal KickFlow:</strong> Database kami menerapkan validasi atomic constraint untuk memastikan tidak ada pemesan lain yang dapat memesan slot waktu yang sama dengan tim Anda.
                </span>
            </div>

            <!-- Submit Button -->
            <button type="submit"
                    class="w-full py-3.5 bg-brand hover:bg-emphasis text-on-brand font-bold text-sm rounded-lg transition-colors flex items-center justify-center gap-2 shadow-sm">
                <span>Konfirmasi Pemesanan Lapangan</span>
                <span aria-hidden="true">→</span>
            </button>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function bookingForm(config) {
        return {
            fields: config.fields || [],
            selectedFieldId: config.selectedFieldId,
            duration: config.duration,
            paymentMethod: config.paymentMethod,
            addons: config.addons || [],
            addonQuantities: config.addonQuantities || {},

            getSelectedField() {
                return this.fields.find(f => f.id == this.selectedFieldId) || this.fields[0] || {};
            },

            getPricePerHour() {
                const f = this.getSelectedField();
                return Number(f.price_per_hour || 0);
            },

            getTotalPrice() {
                return (this.getPricePerHour() * Number(this.duration || 1)) + this.getAddonTotal();
            },

            getAddonTotal() {
                return this.addons.reduce((total, addon) => total + (Number(addon.price || 0) * Number(this.addonQuantities[addon.id] || 0)), 0);
            }
        }
    }
</script>
@endpush
@endsection
