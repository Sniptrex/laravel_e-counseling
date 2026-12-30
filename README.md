# E-Counseling SMPN 31

Aplikasi bimbingan konseling berbasis web (Laravel 10, MySQL) untuk Admin, Guru BK, dan Siswa: kuesioner, booking jadwal, chat konseling, dan laporan.

## Menjalankan

```bash
composer install
cp .env.example .env
php artisan key:generate
# isi DB_DATABASE, DB_USERNAME, DB_PASSWORD di .env
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Data contoh bersifat fiktif. Password bawaan seeder adalah `password`, hanya untuk pengembangan lokal. Ganti sebelum dipakai sungguhan.
