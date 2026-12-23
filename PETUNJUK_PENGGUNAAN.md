# PETUNJUK PENGGUNAAN WEB KASIR MR.DIY

## A. Menjalankan aplikasi

1. Jalankan MySQL Server.
2. Pastikan database `db_web_kasir_diy` dan tujuh tabelnya sudah ada.
3. Cek konfigurasi database pada `.env`.
4. Buka terminal pada folder proyek lalu jalankan `php spark serve`.
5. Buka `http://localhost:8080`.

## B. Akun awal

- Admin: username `admin`, password `AdminDIY2026!`.
- Kasir: username `indah`, password `KasirDIY2026!`.

Segera ubah password melalui menu Profil Akun.

## C. Alur Admin

1. Masuk sebagai Admin.
2. Periksa Profil Toko dan pastikan nama/alamat MR.DIY Entrop benar.
3. Periksa kategori dan data barang. Tambahkan atau ubah data sesuai kebutuhan toko.
4. Buat akun Kasir melalui menu Data Kasir. Akun baru otomatis dibuat dengan role kasir.
5. Admin dapat melakukan transaksi atas nama kasir aktif yang dipilih pada halaman POS.
6. Periksa transaksi melalui Riwayat Transaksi.
7. Gunakan Laporan untuk memilih periode dan mengunduh CSV.

## D. Alur Kasir

1. Masuk menggunakan akun Kasir.
2. Buka menu Kasir / POS.
3. Cari barang berdasarkan nama, kategori, atau kode lalu klik kartu barang.
4. Atur kuantitas melalui tombol + dan −. Hapus barang dari keranjang bila perlu.
5. Pilih metode pembayaran. Untuk Tunai, masukkan uang yang diterima; sistem menghitung kembalian.
6. Tekan Proses Pembayaran dan konfirmasi penyimpanan.
7. Struk akan terbuka. Gunakan tombol Cetak Struk dan pilih printer thermal 58 mm.
8. Riwayat kasir hanya menampilkan transaksi milik akun yang sedang masuk.

## E. Aturan data

- Kode barang yang dikosongkan akan dibuat otomatis dengan pola `BRG-00001`.
- Kode kategori dibuat otomatis.
- Akun kasir dibuat dari menu Data Kasir dan dapat dinonaktifkan tanpa menghapus histori.
- Kategori tidak bisa dihapus selama masih dipakai barang.
- Barang tidak bisa dihapus selama sudah tercatat pada transaksi.
- Transaksi tersimpan bersama detailnya dalam satu transaksi database.
- Harga barang pada checkout dibaca ulang dari database.
- Skema sumber tidak menyediakan kolom stok. Aplikasi ini karena itu tidak mengklaim mengelola stok.

## F. Jika halaman bermasalah

- Pastikan MySQL Server menyala dan `.env` berisi database, username, password, dan port yang benar.
- Pastikan ekstensi PHP `intl`, `mbstring`, dan `mysqli` aktif.
- Jalankan `php spark` untuk melihat daftar perintah dan periksa `writable/logs` jika terjadi error.
- Jangan menjalankan SQL import atau migration lagi pada database yang sudah berisi tabel/data kecuali sudah ada backup dan memang melakukan instalasi baru.
