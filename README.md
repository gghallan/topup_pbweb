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

## pembagian tugas

setiap orang mengerjakan satu branch terpisah lalu mengirim pull request menuju main.

| branch | penanggung jawab | isi tugas |
| --- | --- | --- |
| auth-admin | koordinator | login, register, sanctum, middleware admin, seeder admin |
| catalog | anggota 2 | tabel games dan products, seeder data game, halaman daftar game dan nominal |
| order | anggota 3 | tabel orders, checkout, simulasi pembayaran, riwayat order, halaman verifikasi admin |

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
