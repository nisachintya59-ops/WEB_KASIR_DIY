# WEB KASIR MR.DIY — Entrop, Jayapura

Aplikasi kasir berbasis CodeIgniter 4.7.7 dengan identitas visual kuning-merah yang terinspirasi dari warna MR.DIY. Proyek ini berdiri sendiri dan tidak menggunakan tampilan WEB KASIR INDOMARET.

## Modul yang tersedia

- Login Admin dan Kasir, session, CSRF, dan pembatasan role.
- Dashboard ringkasan toko dan aktivitas penjualan 7 hari terakhir.
- Data barang: tambah, ubah, cari, dan hapus (hapus ditolak bila sudah dipakai transaksi).
- Kategori: tambah, ubah, dan hapus dengan perlindungan relasi barang.
- Data kasir: buat akun, ubah identitas, aktif/nonaktifkan akun.
- Profil satu toko: MR.DIY Entrop, Jayapura.
- Point of Sale: katalog pencarian, keranjang, kuantitas, metode pembayaran tunai/debit/kredit/QRIS/transfer, hitung total dan kembalian.
- Simpan transaksi dan detail transaksi secara atomik dalam database.
- Riwayat transaksi, detail nota, dan cetak struk thermal 58 mm.
- Laporan periode, ringkasan metode pembayaran, dan export CSV.
- Profil akun dan ganti password.

## Persyaratan

- PHP 8.2 atau lebih baru dengan ekstensi `intl`, `mbstring`, `mysqli`, `fileinfo`, dan `json`.
- Composer 2.x.
- MySQL Server 8.x atau versi kompatibel.
- MySQL Workbench.

## Konfigurasi dan menjalankan

1. Ekstrak folder `WEB_KASIR_DIY` ke lokasi kerja.
2. Pastikan `.env` tersedia. Sesuaikan `database.default.password` dengan password MySQL pada komputer.
3. Pastikan database `db_web_kasir_diy` sudah dibuat dan berisi tujuh tabel sesuai `database/db_web_kasir_diy.sql`.
4. Jika database sudah diisi dari file SQL sebelumnya, **jangan impor ulang** dan jangan menjalankan migration/seeder lagi.
5. Buka terminal pada folder proyek dan jalankan:

   ```bash
   composer install
   php spark serve
   ```

6. Buka `http://localhost:8080`.

Jika memulai instalasi benar-benar baru, jalankan database SQL satu kali dari MySQL Workbench. Alternatifnya gunakan migration dan seeder CodeIgniter, tetapi pilih salah satu cara saja.

## Akun awal pengembangan

| Role | Username | Password awal |
|---|---|---|
| Admin | `admin` | `AdminDIY2026!` |
| Kasir | `indah` | `KasirDIY2026!` |

Ganti password awal melalui menu **Profil Akun** setelah masuk. Jangan gunakan password awal untuk deployment publik.

## Struktur data

Aplikasi memakai tabel `pengguna`, `toko`, `kasir`, `kategori`, `barang`, `transaksi`, dan `detail_transaksi`. Skema yang diterima dari Excel tidak mempunyai kolom stok, sehingga versi ini tidak melakukan pengurangan atau pelacakan stok. Harga produk diambil kembali dari database saat checkout; harga dari browser tidak dipercaya.

## Catatan penting

- Satu lokasi toko: MR.DIY Entrop, Jayapura.
- Transaksi tidak menyediakan pengubahan/penghapusan setelah tersimpan untuk menjaga histori.
- Struk menggunakan tata letak thermal 58 mm; ukuran akhir hasil cetak mengikuti konfigurasi printer.
- `writable/logs` dan `.env` disertakan untuk pengembangan lokal. Lindungi kredensial `.env` dan jangan unggah folder ini ke hosting publik.
