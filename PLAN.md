# Rencana Rombak UI/UX KickFlow

Status: direncanakan, belum dieksekusi.

## Tujuan

Mendesain ulang seluruh antarmuka KickFlow dari nol tanpa mengubah fungsi bisnis yang sudah berjalan.

Hasil harus terasa sebagai produk booking futsal yang sengaja dirancang, bukan dashboard/template umum yang diberi warna olahraga. Warna boleh berubah total. Karakter visual, alur booking, dan prioritas informasi harus lebih matang dari UI sekarang.

## Batas Aman

Yang boleh berubah:

- Warna, tipografi, spacing, grid, komponen, ilustrasi, ikon, navigasi, copy UI, dan responsive layout.
- Struktur markup Blade selama behavior lama tetap utuh.
- CSS dan asset frontend yang diperlukan untuk desain baru.
- Tampilan customer dan admin dapat memiliki kebutuhan visual berbeda dalam satu sistem desain.

Yang tidak boleh berubah tanpa tugas terpisah:

- Route, URL, middleware, policy, role, model, migrasi, database schema, dan API contract.
- Nama input form, value, method, action, CSRF, payload request, Alpine state, QRIS flow, webhook Midtrans, dan logika harga.
- Alur booking, anti double-booking, pembayaran QRIS, bayar di tempat, pembatalan, kasir, dan cetak struk.
- Otorisasi customer/admin dan isolasi data booking customer.

## Prinsip Anti AI-Slop

Hindari:

- Glow, gradient dekoratif, glassmorphism, blur besar, dan neon sebagai default.
- Bento grid, badge pill, atau card yang tidak membantu keputusan user.
- Semua elemen memakai radius besar dan shadow sama.
- Emoji untuk ikon produk atau status.
- Hero besar yang mengubur CTA, harga, slot, atau informasi booking.
- Card bertumpuk di dalam card tanpa alasan informasi.
- Warna aksen dipakai pada semua elemen hingga hierarki hilang.
- Copy generik seperti "pengalaman terbaik" atau "solusi modern" tanpa informasi operasional nyata.

Utamakan:

- Kontras tinggi, ruang kosong cukup, type scale tegas, dan konten nyata.
- Satu CTA utama per konteks.
- Status booking/pembayaran yang terbaca dalam sekali lihat.
- Komponen dengan fungsi jelas, bukan dekorasi.
- Desktop untuk kepadatan operasional; mobile untuk keputusan cepat dan touch target aman.

## Arah Desain yang Dipilih Nanti

Sebelum implementasi, pilih satu arah. Jangan mencampur beberapa gaya.

Pilihan kandidat:

1. Warm concrete + cobalt
   Venue urban. Latar abu hangat/off-white, biru cobalt sebagai aksi utama, grafit untuk teks dan struktur. Cocok untuk booking cepat dan admin operasional.

2. Off-white + vermilion
   Sporty editorial. Latar terang hangat, merah-oranye terukur sebagai aksi, navy tua untuk struktur. Enerjik tanpa neon.

3. Midnight navy + brass
   Premium malam hari. Navy gelap terukur, krem hangat, brass sebagai aksen kecil. Cocok bila identitas venue ingin terasa eksklusif.

4. Sand + forest blue
   Tenang dan profesional. Pasir terang, biru kehijauan gelap, charcoal. Cocok bila fokus pada kejelasan sistem dan arena.

Pilihan awal direkomendasikan: warm concrete + cobalt. Alasan: membedakan KickFlow dari tema hijau futsal generik, tetap jelas untuk status dan CTA, serta cukup netral untuk dashboard admin.

## Design System Minimum

Bangun satu sistem kecil sebelum merombak halaman.

### Token

- Background halaman: 2 level.
- Surface: 2 level.
- Teks: utama, sekunder, muted.
- Brand/action: 1 warna utama.
- Status semantic: sukses, peringatan, error, informasi.
- Border: normal dan kuat.
- Radius: maksimal 2 ukuran.
- Shadow: maksimal 2 level, hanya untuk elevasi nyata.
- Spacing scale konsisten.
- Type scale: label, body, body besar, heading section, heading halaman, hero.

### Komponen inti

- Primary, secondary, danger, dan quiet button.
- Input, select, textarea, radio-card, checkbox, error/help text.
- Status badge booking dan pembayaran.
- Alert/flash message.
- Kartu lapangan.
- Kartu statistik operasional.
- Empty state.
- Table desktop dengan fallback mobile yang jelas.
- Receipt/struk khusus print.
- Header/navigasi customer dan admin.

Tidak buat abstraction atau component baru bila class Tailwind/Blade yang ada sudah cukup. Bangun hanya yang dipakai minimal dua kali atau benar-benar mengurangi inkonsistensi.

## Audit Sebelum Implementasi

Buat inventaris halaman dan state sebelum menulis CSS atau Blade.

### Customer

- Beranda.
- Daftar lapangan: aktif, filter, urutan, kosong.
- Detail lapangan: jadwal tersedia, tidak ada slot, gambar ada/tidak ada.
- Form booking: validation error, add-on ada/tidak ada, QRIS, cash, total biaya.
- Riwayat booking: daftar, kosong, pending/confirmed/completed/cancelled.
- Detail booking/tiket: QRIS belum bayar, cash, add-on, catatan, print.
- Login dan register: validation error.
- Chatbot: trigger, panel, mobile, fokus keyboard, state gagal jaringan.

### Admin

- Dashboard statistik dan transaksi terbaru.
- Kasir: filter, status queue, tabel desktop, layar kecil, aksi confirm/pay/complete/cancel, struk.
- Lapangan: daftar, kosong, aktif/nonaktif, create, edit, upload image error.
- Add-on: daftar, aktif/nonaktif, create, edit, delete allowed/blocked.

### Kontrak behavior yang dikunci

- Named route dan parameter.
- Form `method`, `action`, `name`, `value`, CSRF, spoofed method.
- Alpine `x-data`, `x-model`, event, dan kalkulasi total booking.
- Print marker `.print-container`, `.print-receipt`, dan elemen `print:hidden`.
- QRIS endpoint dan copy state pembayaran.
- Role condition customer/admin.

## Urutan Implementasi

Jangan rombak seluruh aplikasi dalam satu batch.

### Phase 0 — Baseline dan referensi

1. Baca `AGENTS.md`, `.ai/rules` bila ada, dan skill UI/UX relevan.
2. Jalankan full test suite dan `npm run build` untuk baseline.
3. Ambil screenshot mobile 375px, tablet, desktop dari semua flow penting.
4. Catat HTML marker/function yang tidak boleh hilang.
5. Pilih arah desain tunggal dan tulis token ringkas sebelum edit.

Selesai bila baseline test/build hijau dan arah desain disetujui.

### Phase 1 — Foundation

Scope:

- `resources/css/app.css`.
- `resources/views/layouts/app.blade.php`.
- Font, token, base typography, navigation, footer, flash message, focus state, print boundary.

Kriteria:

- Tidak ada legacy color mapping sementara yang memalsukan desain baru.
- Navigasi customer dan admin tetap bisa diakses.
- Mobile menu tidak overflow.
- Focus keyboard jelas.
- `prefers-reduced-motion` dihormati.
- Print menyisakan receipt saja.

Review screenshot dahulu sebelum lanjut.

### Phase 2 — Customer discovery

Scope:

- `resources/views/welcome.blade.php`.
- `resources/views/fields/index.blade.php`.
- `resources/views/fields/show.blade.php`.

Tujuan keputusan user:

- Beranda: alasan dan CTA untuk mulai booking.
- Katalog: pilih lapangan berdasarkan tipe, harga, dan detail.
- Detail: pahami lapangan lalu cek slot.

Kriteria:

- Tidak ada hero dekoratif yang mengubur katalog/CTA.
- Filter dan sort tidak overflow di 375px.
- Card lapangan mudah dibandingkan.
- CTA booking konsisten.
- Image fallback terlihat disengaja.

Review screenshot dahulu sebelum lanjut.

### Phase 3 — Customer conversion dan tiket

Scope:

- `resources/views/bookings/create.blade.php`.
- `resources/views/bookings/index.blade.php`.
- `resources/views/bookings/show.blade.php`.
- `resources/views/auth/login.blade.php`.
- `resources/views/auth/register.blade.php`.

Tujuan keputusan user:

- Booking: pilih waktu, tambahan, metode bayar, lihat total, lalu submit yakin.
- Riwayat: cari status booking cepat.
- Tiket: tahu jadwal, status bayar, langkah berikutnya, dan cetak.
- Auth: masuk/daftar tanpa gangguan visual.

Kriteria:

- Semua input `name` dan behavior Alpine tetap.
- QRIS dan cash dibedakan secara jelas, tanpa menjanjikan status yang salah.
- Total biaya tidak tersembunyi.
- Error form terbaca dan fokus tetap masuk akal.
- Aksi layar tidak ikut masuk print receipt.

Review screenshot dan print preview dahulu sebelum lanjut.

### Phase 4 — Admin operasi

Scope:

- `resources/views/dashboard.blade.php`.
- `resources/views/admin/cashier/*`.
- `resources/views/admin/fields/*`.
- `resources/views/admin/addons/*`.

Tujuan keputusan operator:

- Dashboard: apa perlu ditindak hari ini.
- Kasir: booking mana perlu dikonfirmasi/dibayar/diselesaikan.
- Lapangan dan add-on: data apa perlu dikelola.

Kriteria:

- Tabel desktop tetap cepat dipindai.
- Pada mobile, table dibungkus scroll horizontal berlabel jelas atau menjadi card list bila data terlalu padat.
- Aksi kritis punya label atau tooltip, bukan ikon tanpa konteks.
- Status booking dan pembayaran tidak bergantung hanya pada warna.
- Tombol action memiliki touch target minimal 44px di layar kecil.
- Receipt kasir tetap print-only dengan struktur ringkas.

Review screenshot dahulu sebelum lanjut.

### Phase 5 — Chatbot dan edge state

Scope:

- Widget chatbot pada layout.
- Empty state, loading state, error state, no-data state yang tersisa.

Kriteria:

- Widget tidak menutupi CTA/form penting di 375px.
- Tombol buka/tutup punya label aksesibel.
- Keyboard: Escape menutup panel, focus jelas.
- Tidak ada glow/ornamen berlebihan.
- Chat error dapat dibaca dan tidak memutus alur halaman.

### Phase 6 — QA, review, dan polish

1. Jalankan test feature penuh.
2. Jalankan `npm run build`.
3. Jalankan `git diff --check`.
4. Jalankan Pint bila gateway mengizinkan executable.
5. Jalankan `php artisan view:cache`, lalu clear cache.
6. Browser QA 375px, 768px, 1440px:
   - Tidak ada horizontal overflow.
   - Tidak ada clipped text/button.
   - Kontras teks dan status memadai.
   - CTA terlihat.
   - Form dapat dipakai dengan keyboard.
7. Browser print preview untuk tiket customer dan kasir:
   - Hanya receipt tercetak.
   - Tombol/navigasi/chatbot tidak tercetak.
   - Tidak ada halaman kosong dari flex/min-height.
8. Review diff mandiri atau independent reviewer.
9. Update `README.md` dengan behavior/perubahan UI dan changelog.

## Strategy Testing

Setiap behavior baru atau bug fix wajib TDD:

1. Tambah satu feature test minimal.
2. Jalankan test dan lihat gagal karena behavior belum ada.
3. Terapkan perubahan minimal.
4. Jalankan test hingga hijau.
5. Jalankan suite relevan setelah setiap batch.

Untuk restyling murni, pertahankan test flow yang sudah ada dan tambah test marker hanya pada batas penting:

- Print receipt marker dan `print:hidden`.
- Mobile-safe wrapper/filter/table.
- Copy state pembayaran QRIS/cash yang menentukan ekspektasi customer.
- CTA penting tetap merender di halaman target.

Jangan membuat test yang mengunci class visual detail kecuali class itu melindungi behavior responsive/print penting.

## Checklist Acceptance

### Product

- Customer dapat memilih lapangan, cek slot, booking, memilih QRIS/cash, melihat tiket, membatalkan booking pending, dan cetak receipt.
- Admin dapat melihat dashboard, filter kasir, confirm/pay/complete/cancel booking, cetak struk, serta CRUD lapangan/add-on sesuai izin lama.
- Chatbot tetap tersedia dan role-aware.

### Visual

- Tampilan punya identitas visual tunggal, bukan campuran gaya lama dan baru.
- Hierarki halaman terbaca dalam 3 detik: tujuan, data utama, aksi utama.
- Tidak ada dekorasi tanpa fungsi.
- Desktop tidak hanya versi besar dari mobile.
- Mobile bukan desktop yang dipersempit.

### Technical

- Semua test hijau.
- `npm run build` hijau.
- `git diff --check` hijau.
- Blade cache hijau.
- Tidak ada dependency baru tanpa persetujuan.
- Tidak ada route, input contract, payment behavior, atau authorization yang berubah tanpa tugas eksplisit.
- README diperbarui.

## Cara Kerja Agar Review Tidak Terlambat

- Kirim screenshot maksimal 2–3 halaman per batch.
- Minta keputusan arah visual setelah Phase 1 dan Phase 2, bukan setelah semua halaman selesai.
- Jangan lanjut ke Phase berikutnya bila arah visual dinilai salah.
- Simpan fitur lama; ubah hanya representasi visual dan struktur informasi.
- Jangan commit atau push tanpa instruksi eksplisit.

## Non-Goal

Rencana ini bukan:

- Rebrand penuh termasuk nama/logo bisnis.
- Perubahan pricing, payment provider, database, atau flow operasional.
- Penambahan fitur baru untuk "melengkapi" desain.
- Migrasi frontend framework.
- Penggantian semua Blade dengan SPA.

Prinsip akhir: desain baru harus membantu orang memilih slot, membayar, dan mengelola arena lebih cepat. Jika elemen tidak membantu keputusan atau aksi tersebut, hapus.
