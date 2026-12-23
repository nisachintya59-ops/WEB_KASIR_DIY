# Fondasi Database WEB KASIR MR.DIY

Database yang digunakan: `db_web_kasir_diy`

## Tabel

1. `pengguna` — akun login dan peran Admin/Kasir. Ini tabel tambahan untuk autentikasi aplikasi; tidak tercantum pada tabel transaksi 3NF di Excel.
2. `toko` — identitas cabang MR.DIY Entrop, Jayapura.
3. `kasir` — profil kasir dan relasi ke akun `pengguna`.
4. `kategori` — kategori produk.
5. `barang` — data produk dan harga.
6. `transaksi` — ringkasan transaksi, kasir, toko, pembayaran, uang diterima, dan kembalian.
7. `detail_transaksi` — daftar barang per transaksi, kuantitas, harga saat transaksi, dan subtotal.

## Penyesuaian terhadap Excel 3NF

- Kode toko distandarkan menjadi `TOKO001`, karena sheet 3NF menampilkan `TOKOH0001` pada master toko tetapi `TOKO001` pada transaksi.
- Kolom `TOTAL ITEM` di `detail_transaksi` ditafsirkan sebagai nilai subtotal per baris; kolom database dinamai `subtotal` agar maknanya lebih jelas.
- Tabel `pengguna` ditambahkan agar login Admin dan Kasir tidak bercampur dengan data transaksi.
- Harga satuan disimpan pada detail transaksi agar histori harga pada transaksi lama tidak berubah ketika harga barang diperbarui.
- Belum ada kolom stok karena rancangan Excel 3NF yang dikirim tidak mencantumkan stok. Kita bisa menambahkannya setelah aturan stok disepakati.

## Data awal

Seeder mengisi satu toko, satu profil kasir, tiga kategori, dan lima barang dari sheet 3NF. Data transaksi belum diisi karena angka pada Excel (Rp131.000) berbeda dari contoh struk foto (Rp21.000).

## Akun uji (untuk modul login yang akan dibuat setelah fondasi database)

| Peran | Username | Password awal |
|---|---|---|
| Admin | `admin` | `AdminDIY2026!` |
| Kasir | `indah` | `KasirDIY2026!` |

Password disimpan sebagai hash oleh seeder, bukan sebagai teks biasa. Ganti password awal setelah modul login aktif.
