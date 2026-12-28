# Wimcycle

Wimcycle adalah website katalog sepeda yang dibuat dengan PHP. Pengunjung dapat melihat kategori dan produk sepeda, membuka detail produk, menyaring produk berdasarkan rentang harga, serta mengurutkan daftar produk berdasarkan waktu. Website juga menyediakan halaman dealer dan login untuk admin, superadmin, serta dealer. Beberapa tautan seperti blog, acara, dukungan, dan keranjang masih mengarah ke halaman placeholder.

## Persyaratan

- PHP dengan ekstensi `mysqli` aktif
- MySQL atau MariaDB
- Node.js dan npm untuk memasang Bootstrap serta Bootstrap Icons

## Menjalankan di XAMPP

1. Letakkan proyek di folder `htdocs` XAMPP, misalnya `C:\xampp\htdocs\wimcycle`.
2. Jalankan layanan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buat database MySQL bernama `wimcycle_db`, lalu siapkan tabel dan data yang digunakan website. Dump/skema database tidak disertakan dalam repositori ini.
4. Pastikan pengaturan koneksi di `koneksi.php` cocok dengan MySQL lokal. Pengaturan bawaan menggunakan host `localhost`, pengguna `root`, kata sandi kosong, dan database `wimcycle_db`.
5. Buka terminal di folder proyek, lalu pasang dependensi frontend:

   ```powershell
   npm install
   ```

6. Buka website di `http://localhost/wimcycle/`.

## Menjalankan dengan server PHP bawaan

Pastikan MySQL berjalan dan database sudah disiapkan. Dari folder proyek, jalankan:

```powershell
php -S localhost:8000
```

Kemudian kunjungi `http://localhost:8000/`. Hentikan server dengan `Ctrl+C`.

## Halaman utama

- `index.php` — beranda dan kategori produk
- `pages/produks/produk.php` — katalog dengan filter harga dan pengurutan
- `pages/produks/detail_produk.php` — detail sepeda
- `pages/dealer.php` — daftar dealer
- `pages/auth/login.php` — halaman masuk
- `pages/dashboards/` — dashboard berdasarkan peran pengguna
