# topup_pbweb

sistem top-up game mirip codashop yang dibangun dengan laravel 12. ini adalah tugas mata kuliah pemrograman web berbasis framework.

## kebutuhan

- php 8.2 atau lebih baru, sudah termasuk di xampp
- composer
- mysql atau mariadb dari xampp

## menjalankan aplikasi

1. jalankan mysql melalui xampp control panel
2. buat database bernama `topup_pbweb` melalui phpmyadmin
3. clone repository kemudian install dependensi

```sh
git clone https://github.com/gghallan/topup_pbweb.git
cd topup_pbweb
composer install
copy .env.example .env
```

4. tempelkan app_key dari koordinator ke file `.env`
5. jalankan migrasi dan seeder

```sh
php artisan migrate --seed
php artisan serve
```

aplikasi berjalan di http://127.0.0.1:8000

konfigurasi database ada di `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=topup_pbweb
DB_USERNAME=root
DB_PASSWORD=
```

pengaturan di atas cocok untuk xampp bawaan. jika mysql memakai password, sesuaikan `DB_PASSWORD`.

## app_key

app_key hanya dibuat sekali oleh koordinator kemudian dibagikan ke seluruh tim melalui whatsapp. setelah menerima app_key, tempelkan ke dalam file .env. jangan menjalankan php artisan key:generate karena perintah tersebut akan mengganti key dan membuat session login menjadi hilang.

file .env tidak boleh di-commit karena repository ini bersifat publik.

## api auth

sistem memakai sanctum untuk token. endpoint yang tersedia:

| method | url | keterangan |
| --- | --- | --- |
| post | /api/register | daftar akun baru, langsung dapat token |
| post | /api/login | masuk, dapat token |
| post | /api/logout | keluar, token yang dipakai jadi tidak berlaku |
| get | /api/me | lihat data akun yang sedang masuk |

contoh ambil token:

```sh
curl -X POST http://127.0.0.1:8000/api/login -H "Content-Type: application/json" -d "{\"email\":\"admin@topup.test\",\"password\":\"password\"}"
```

response berisi `token`, lalu dipakai pada header request berikutnya:

```sh
curl http://127.0.0.1:8000/api/me -H "Authorization: Bearer TOKEN_DARI_LOGIN"
```

akun admin dibuat melalui seeder, jadi setelah clone jalankan:

```sh
php artisan migrate --seed
```

email `admin@topup.test`, password `password`. ini hanya untuk keperluan lokal, jangan dipakai pada server yang bisa diakses publik.

## skema database

| tabel | keterangan |
| --- | --- |
| users | akun customer dan admin |
| games | daftar game yang bisa di top up |
| products | nominal dan harga top up per game |
| payment_methods | metode pembayaran yang tersedia |
| transactions | transaksi top up milik customer |
| payments | catatan pembayaran untuk setiap transaksi |

## pembagian tugas

setiap orang mengerjakan satu branch terpisah lalu mengirim pull request menuju main.

| branch | penanggung jawab | isi tugas |
| --- | --- | --- |
| auth-admin | gghallan | login, register, sanctum, middleware admin, seeder admin |
| catalog | Pirzzn0 | tabel games dan products, seeder data game, halaman daftar game dan nominal |
| order | vinopga94 | tabel transactions, payments, dan payment_methods, checkout, simulasi pembayaran, riwayat transaksi, halaman verifikasi admin |

## alur kerja

1. ambil perubahan terbaru dengan git pull origin main
2. pindah ke branch sendiri dengan git checkout nama-branch
3. kerjakan tugas pada branch tersebut
4. commit dengan pesan huruf kecil
5. push branch ke github
6. buka pull request menuju main
7. tunggu review kemudian merge

## aturan

- dilarang mengerjakan langsung pada branch main
- hanya menyentuh file yang menjadi bagian tugas sendiri
- pesan commit ditulis dengan huruf kecil
- file .env tidak boleh ikut ter-commit
- database memakai mysql dari xampp, bukan sqlite
- jangan menjalankan php artisan key:generate
- routes/api.php hanya penghubung, tambahkan route di file branch masing-masing
- route katalog ditulis di routes/catalog.php, route order ditulis di routes/order.php
