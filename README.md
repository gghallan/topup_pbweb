# topup_pbweb

sistem top-up game mirip codashop yang dibangun dengan laravel 13. ini adalah tugas mata kuliah pemrograman web berbasis framework.

## menjalankan aplikasi

```sh
git clone https://github.com/gghallan/topup_pbweb.git
cd topup_pbweb
composer install
copy .env.example .env
php artisan migrate
php artisan serve
```

aplikasi berjalan di http://127.0.0.1:8000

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

akun admin dibuat lewat seeder, jadi setelah clone jalankan:

```sh
php artisan migrate
php artisan db:seed
```

email `admin@topup.test`, password `password`. ini hanya untuk keperluan lokal, jangan dipakai pada server yang bisa diakses publik.

## pembagian tugas

setiap orang mengerjakan satu branch terpisah lalu mengirim pull request menuju main.

| branch | penanggung jawab | isi tugas |
| --- | --- | --- |
| auth-admin | gghallan | login, register, sanctum, middleware admin, seeder admin |
| catalog | Pirzzn0 | tabel games dan products, seeder data game, halaman daftar game dan nominal |
| order | vinopga94 | tabel orders, checkout, simulasi pembayaran, riwayat order, halaman verifikasi admin |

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
