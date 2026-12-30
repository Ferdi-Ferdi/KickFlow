@extends('layouts.app')

@section('title', 'Daftar Lapangan Futsal - KickFlow')

@section('content')
<!-- Header Banner -->
<div class="page-heading on-teal bg-soft border-b border-line py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="inline-flex items-center gap-2 text-xs font-mono uppercase tracking-wider text-brand font-semibold mb-2">
            <span>[VENUES]</span>
            <span>KIKFLOW ARENA CATALOG</span>
        </div>
        <h1 class="font-display text-3xl font-bold tracking-tight text-ink">Daftar Lapangan Futsal</h1>
        <p class="mt-1 text-sm text-secondary max-w-xl">
            Pilih arena futsal berstandar kompetisi dengan fasilitas lengkap dan booking jadwal secara instan online.
        </p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Filter and Sort Bar -->
    <div class="venue-filter bg-card rounded-xl border border-edge p-3.5 mb-8 flex flex-col md:flex-row items-stretch md:items-center justify-between gap-4">

        <!-- Type Filter Buttons -->
        <div class="flex items-center gap-1.5 overflow-x-auto">
            <span class="text-xs font-mono text-muted uppercase tracking-wider mr-2 hidden sm:inline">Tipe:</span>
            <a href="{{ route('fields.index', array_merge(request()->query(), ['type' => 'semua'])) }}"
               class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ !request('type') || request('type') === 'semua' ? 'bg-brand text-on-brand' : 'bg-tint text-secondary hover:text-ink border border-edge' }}">
                Semua Lapangan
            </a>
            <a href="{{ route('fields.index', array_merge(request()->query(), ['type' => 'indoor'])) }}"
               class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ request('type') === 'indoor' ? 'bg-brand text-on-brand' : 'bg-tint text-secondary hover:text-ink border border-edge' }}">
                Indoor Vinyl
            </a>
            <a href="{{ route('fields.index', array_merge(request()->query(), ['type' => 'outdoor'])) }}"
               class="px-3.5 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ request('type') === 'outdoor' ? 'bg-brand text-on-brand' : 'bg-tint text-secondary hover:text-ink border border-edge' }}">
                Outdoor Sintetis
            </a>
        </div>

        <!-- Sort Filter -->
        <form method="GET" action="{{ route('fields.index') }}" class="flex items-center gap-2 justify-end">
            @if(request('type'))
                <input type="hidden" name="type" value="{{ request('type') }}">
            @endif
            <label for="sort" class="text-xs font-mono text-muted uppercase tracking-wider whitespace-nowrap">Urutkan:</label>
            <select name="sort" id="sort" onchange="this.form.submit()"
                    class="bg-tint border border-edge text-ink text-xs rounded-lg px-3 py-1.5 focus:ring-1 focus:ring-brand focus:border-brand focus:outline-none">
                <option value="nama" {{ request('sort') === 'nama' ? 'selected' : '' }}>Nama Lapangan (A-Z)</option>
                <option value="harga_asc" {{ request('sort') === 'harga_asc' ? 'selected' : '' }}>Tarif: Termurah</option>
                <option value="harga_desc" {{ request('sort') === 'harga_desc' ? 'selected' : '' }}>Tarif: Termahal</option>
            </select>
        </form>
    </div>

    <!-- Fields Grid -->
    <div class="venue-grid grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($fields as $field)
            <div class="venue-card bg-card rounded-xl border border-edge hover:border-brand/50 transition-all duration-150 flex flex-col group overflow-hidden">

                <!-- Image / Pitch Graphics Header -->
                <div class="venue-media h-44 bg-soft border-b border-line relative flex items-center justify-center p-4">
                    @if($field->imageUrl())
                        <img src="{{ $field->imageUrl() }}" alt="{{ $field->name }}" class="absolute inset-0 w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-t from-[#070b09]/65 to-transparent"></div>
                    @else
                        <div class="venue-pitch" aria-hidden="true"></div>
                    @endif

                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-md text-[10px] font-mono font-bold uppercase tracking-wider {{ $field->type === 'indoor' ? 'bg-info/15 text-info border border-info/30' : 'bg-warning/15 text-warning border border-warning/30' }}">
                        {{ $field->type }}
                    </span>

                    <span class="absolute top-3 right-3 px-2 py-0.5 rounded text-[10px] font-mono font-semibold bg-brand/15 text-emphasis border border-brand/30">
                        Tersedia
                    </span>
                </div>

                <!-- Body -->
                <div class="p-5 flex-1 flex flex-col justify-between space-y-4">
                    <div>
                        <h3 class="font-display text-lg font-bold text-ink group-hover:text-emphasis transition-colors">
                            {{ $field->name }}
                        </h3>
                        <p class="mt-1.5 text-xs text-secondary line-clamp-2 leading-relaxed">
                            {{ $field->description ?? 'Lapangan futsal profesional dengan rumput berkualitas dan fasilitas pencahayaan memadai.' }}
                        </p>
                    </div>

                    <!-- Facility Badges -->
                    <div class="flex items-center gap-1.5 text-[10px] font-mono text-muted">
                        <span class="px-2 py-0.5 rounded bg-tint border border-edge">Standar Turnamen</span>
                        <span class="px-2 py-0.5 rounded bg-tint border border-edge">Pencahayaan LED</span>
                    </div>

                    <!-- Price & Actions -->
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
                Tidak ada lapangan yang sesuai dengan kriteria filter Anda.
            </div>
        @endforelse
    </div>
</div>
@endsection
