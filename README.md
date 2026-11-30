# ENT Inventory

**EEPIS News & Network Team Inventory Management System** adalah aplikasi internal untuk melihat dan mengelola inventaris ENT, peminjaman, pengembalian, anggota, laporan, dan aktivitas operasional.

README ini menjelaskan kemampuan aplikasi, alur kerja, teknologi, instalasi lokal, dan perintah pengembangan. Untuk kebutuhan operasional, selalu sesuaikan konfigurasi dengan lingkungan organisasi dan lindungi data anggota.

## Daftar isi

- [Ringkasan fitur](#ringkasan-fitur)
- [Alur kerja utama](#alur-kerja-utama)
- [Hak akses](#hak-akses)
- [Teknologi](#teknologi)
- [Struktur proyek](#struktur-proyek)
- [Persyaratan](#persyaratan)
- [Instalasi lokal](#instalasi-lokal)
- [Akun pengelola dan data uji](#akun-pengelola-dan-data-uji)
- [Import dan ekspor](#import-dan-ekspor)
- [Penyimpanan foto](#penyimpanan-foto)
- [Perintah pengembangan](#perintah-pengembangan)
- [Catatan keamanan dan operasional](#catatan-keamanan-dan-operasional)
- [Pemecahan masalah](#pemecahan-masalah)

## Ringkasan fitur

- **Inventaris:** katalog barang, kategori, foto, jumlah unit tersedia, dan informasi kondisi unit.
- **Peminjaman:** keranjang barang, penerimaan SOP, pengajuan terjadwal atau mendadak, status transaksi, komentar, dan riwayat perubahan.
- **Pengembalian:** pengajuan pengembalian, pemeriksaan kondisi, checklist, foto bukti, dan keputusan verifikasi.
- **Pelaporan masalah:** anggota dapat melaporkan masalah barang; pengelola dapat meninjau dan memperbarui tindak lanjut.
- **Anggota dan akun:** data anggota, akun pengguna, impor/ekspor anggota, serta masa jabatan pengelola.
- **Notifikasi dan pengumuman:** notifikasi aktivitas akun dan informasi yang dikelola pengurus.
- **Laporan:** ekspor data inventaris atau riwayat peminjaman ke CSV, serta halaman siap cetak yang dapat disimpan sebagai PDF melalui browser.
- **Pengalaman penggunaan:** dashboard berbasis peran, tampilan responsif, mode terang/gelap, dan pengaturan akun.

## Alur kerja utama

### Peminjaman

1. Anggota masuk menggunakan NRP, melihat ketersediaan barang, lalu menambahkan barang ke keranjang.
2. Anggota menyetujui SOP dan mengisi waktu peminjaman serta pengembalian.
3. Pengajuan tersimpan dengan status menunggu keputusan pengelola.
4. ADMIN meninjau pengajuan, menyetujui atau menolak, dan mencatat penyerahan barang. Unit yang telah dialokasikan tidak ditampilkan sebagai tersedia.
5. Status, komentar, dan keputusan dapat dilihat pada halaman transaksi dan notifikasi.

### Pengembalian

1. Anggota mengajukan pengembalian untuk transaksi yang sudah diserahkan.
2. Anggota melengkapi data kondisi, checklist, dan foto jika diminta.
3. ADMIN memeriksa barang dan memverifikasi hasilnya.
4. Jika ditemukan masalah, transaksi menunggu pemeriksaan atau tindak lanjut; unit yang kondisinya tidak layak tidak ditawarkan sebagai unit tersedia.

### Pengelolaan inventaris

ADMIN mengelola data barang, kategori, dan unit fisik. Data dapat ditambahkan satu per satu atau melalui template impor. Perubahan ketersediaan mengikuti status unit dan transaksi aktif.

## Hak akses

| Fitur | USER | ADMIN / Korlab | SUPER_ADMIN / Webmaster |
| --- | :---: | :---: | :---: |
| Melihat dashboard dan katalog inventaris | Ya | Ya | Ya |
| Mengajukan dan melihat peminjaman sendiri | Ya | - | - |
| Meninjau, memutuskan, dan menyerahkan peminjaman | - | Ya | - |
| Mengajukan pengembalian | Ya | - | - |
| Memverifikasi pengembalian | - | Ya | - |
| Mengelola barang, kategori, dan unit | - | Ya | - |
| Melaporkan atau menindaklanjuti masalah barang | Membuat laporan | Meninjau dan menindaklanjuti | Melihat |
| Mengelola data anggota dan impor anggota | - | - | Ya |
| Mengelola pengumuman | - | Ya | Ya |
| Membuka laporan inventaris dan peminjaman | - | Ya | Ya |
| Melihat audit log seluruh sistem | - | - | Ya |

Semua halaman yang memuat transaksi menerapkan pembatasan data berdasarkan peran dan kepemilikan. Menu di antarmuka bukan satu-satunya kontrol akses; route aplikasi juga dilindungi middleware autentikasi dan role.

## Teknologi

| Area | Teknologi |
| --- | --- |
| Backend | PHP `^8.3`, Laravel `^13.17` (terpasang: Laravel 13.42) |
| Database | MySQL atau MariaDB |
| Tampilan | Blade, CSS, dan JavaScript |
| Asset pipeline | Vite 8, Laravel Vite Plugin |
| CSS tooling | Tailwind CSS 4 tersedia pada toolchain; tampilan aplikasi juga memakai design system CSS bersama |
| Pengujian | PHPUnit 12 |

PDF laporan dibuat dari halaman HTML siap cetak dan dialog print browser; aplikasi tidak memerlukan paket PDF server-side untuk alur ini. Pilih **Save as PDF** pada dialog cetak untuk menyimpan berkas PDF.

## Struktur proyek

```text
app/
  Console/Commands/   Perintah bootstrap akun pengelola
  Http/Controllers/  Alur HTTP, validasi, dan proses bisnis
  Models/             Model dan relasi Eloquent
  Notifications/      Notifikasi aplikasi
  Support/            Helper lintas fitur
database/
  migrations/         Skema database
  seeders/            Data referensi dan data uji lokal
resources/
  views/              Halaman dan komponen Blade
  css/ js/            Entry point asset Vite
routes/web.php        Route web dan pembatasan peran
public/               Entry point dan aset publik
tests/                Feature dan unit tests
```

## Persyaratan

- PHP 8.3 atau lebih baru yang didukung oleh Laravel 13.
- Composer.
- Node.js dan npm.
- MySQL atau MariaDB untuk instalasi standar proyek.
- Ekstensi PHP Laravel yang umum diperlukan, termasuk `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `tokenizer`, `xml`, dan `ctype`.

## Instalasi lokal

Contoh berikut menggunakan PowerShell pada Windows. Buat database MySQL terlebih dahulu, lalu jalankan dari direktori proyek.

1. Pasang dependency PHP dan siapkan file environment:

   ```powershell
   composer install
   Copy-Item .env.example .env
   php artisan key:generate
   ```

2. Edit `.env` dan sesuaikan setidaknya `APP_URL`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` dengan mesin lokal.

3. Pasang dependency frontend dan build asset:

   ```powershell
   npm install
   npm run build
   ```

4. Jalankan migrasi serta seeder data referensi:

   ```powershell
   php artisan migrate --seed
   ```

5. Siapkan link untuk foto yang disimpan pada disk publik:

   ```powershell
   php artisan storage:link
   ```

6. Jalankan aplikasi:

   ```powershell
   php artisan serve
   ```

   Buka alamat yang ditampilkan Artisan, biasanya `http://127.0.0.1:8000`.

Untuk hot reload frontend selama pengembangan, jalankan `npm run dev` di terminal terpisah dari `php artisan serve`.

> **Peringatan database:** `php artisan migrate:fresh` menghapus semua tabel dan data sebelum menjalankan ulang migrasi. Gunakan hanya pada database lokal yang boleh dihapus, bukan pada database yang berisi data penting.

## Akun pengelola dan data uji

Seeder standar (`php artisan migrate --seed` atau `php artisan db:seed`) mengisi data referensi seperti role, divisi, jabatan, generasi, dan kategori. Seeder standar tidak membuat akun pengelola.

Buat akun pengelola pertama secara interaktif setelah seeder standar berhasil:

```powershell
php artisan ent:create-admin
php artisan ent:create-super-admin
```

Perintah meminta username dan password secara tersembunyi, memvalidasi konfirmasi password, lalu menolak pembuatan akun kedua untuk role pengelola yang sama. Gunakan password unik yang kuat dan simpan melalui pengelola kredensial organisasi.

Untuk mencoba alur aplikasi dengan data sintetis, gunakan seeder berikut **hanya pada environment `local` atau `testing`**:

```powershell
php artisan db:seed --class="Database\Seeders\DemoDataSeeder"
```

Seeder tersebut membuat contoh anggota, inventaris, transaksi, pengembalian, notifikasi, dan data operasional. Seeder memiliki guard environment; jangan menonaktifkan guard atau menjalankannya pada data produksi.

## Import dan ekspor

- Gunakan tombol unduh template pada halaman import untuk mendapatkan format terbaru.
- Import anggota dikhususkan untuk SUPER_ADMIN; import data inventaris/unit dikhususkan untuk ADMIN.
- Periksa kode barang, NRP, dan kolom wajib sebelum mengunggah. Baris yang tidak valid dapat menyebabkan batch ditolak sesuai validasi import.
- File CSV anggota dapat berisi password awal. Batasi akses ke file tersebut, bagikan kredensial melalui kanal aman, lalu hapus salinan kerja setelah import.
- Halaman **Laporan** menggabungkan pemilihan jenis data dan format keluaran. Inventaris dan riwayat peminjaman dapat diekspor sebagai CSV atau dibuka sebagai halaman siap cetak/PDF.
- Filter tanggal dan status tersedia untuk laporan peminjaman.

## Penyimpanan foto

Foto inventaris disimpan menggunakan disk `public` Laravel di `storage/app/public`. Agar dapat diakses melalui web, jalankan `php artisan storage:link`; tautan `public/storage` akan mengarah ke direktori tersebut. Jangan memindahkan foto upload secara manual ke folder publik lain tanpa memperbarui disk dan URL aplikasi.

Pada server produksi, pastikan direktori storage dapat ditulis oleh proses web, tersedia backup, dan akses berkas sudah sesuai dengan kebijakan data organisasi.

## Perintah pengembangan

| Tujuan | Perintah |
| --- | --- |
| Menjalankan server lokal | `php artisan serve` |
| Menjalankan Vite dengan hot reload | `npm run dev` |
| Build asset produksi | `npm run build` |
| Menjalankan pengujian | `php artisan test --compact` |
| Memformat PHP yang berubah | `vendor/bin/pint --dirty --format agent` |
| Melihat route aplikasi | `php artisan route:list` |
| Membersihkan cache aplikasi | `php artisan optimize:clear` |

## Catatan keamanan dan operasional

- Jangan commit `.env`, kredensial, file CSV anggota, atau data pribadi ke repository.
- Di produksi, gunakan `APP_ENV=production`, `APP_DEBUG=false`, HTTPS, password database yang kuat, serta cookie sesi yang aman.
- Siapkan strategi backup dan pemulihan untuk database serta `storage/app/public`.
- Batasi akses akun pengelola sesuai tanggung jawab. SUPER_ADMIN memiliki akses manajemen anggota dan audit log; ADMIN menangani operasional inventaris dan keputusan transaksi.
- Reset password mandiri melalui email/OTP tidak tersedia. Ikuti prosedur internal organisasi untuk pemulihan akun.
- Sebelum deployment, jalankan migrasi dengan rencana backup dan verifikasi perubahan pada environment staging.

## Pemecahan masalah

### Foto tidak tampil

Pastikan foto berada pada `storage/app/public`, link `public/storage` sudah dibuat, dan `APP_URL` sesuai dengan alamat aplikasi. Bila link belum tersedia, jalankan `php artisan storage:link`.

### Database tidak dapat diakses

Pastikan database sudah dibuat, kredensial `DB_*` di `.env` benar, ekstensi PDO MySQL aktif, lalu jalankan `php artisan config:clear` sebelum mencoba kembali.

### Asset tidak diperbarui

Jalankan `npm install` bila dependency frontend belum tersedia, lalu `npm run build`. Untuk pengembangan aktif gunakan `npm run dev`.

### PDF membuka dialog cetak

Itu perilaku yang diharapkan: halaman laporan menggunakan fitur print browser. Pilih **Save as PDF** sebagai printer/tujuan, lalu simpan berkasnya.
