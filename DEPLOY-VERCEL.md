# Deploy ke Vercel

1. Buat database MySQL online (contoh: TiDB Cloud lewat Vercel Marketplace).
2. Di Vercel: Settings > Environment Variables, isi:

| Nama | Isi |
| --- | --- |
| `APP_KEY` | hasil `php artisan key:generate --show` |
| `APP_URL` | alamat website, misalnya `https://nama-proyek.vercel.app` |
| `DB_HOST` | host database |
| `DB_PORT` | port database (TiDB: `4000`) |
| `DB_DATABASE` | nama database |
| `DB_USERNAME` | username database |
| `DB_PASSWORD` | password database |

3. Isi tabel sekali saja dari Codespace (bukan otomatis saat deploy). Isi variabel `DB_*`
   yang sama di terminal, lalu jalankan:

```bash
export MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt
read -rsp "Password akun awal: " SEED_PASSWORD && export SEED_PASSWORD
php artisan migrate --seed --force
```

4. Redeploy di Vercel.

Setiap ada migrasi baru, jalankan `php artisan migrate --force` (tanpa `--seed`) ke database
online sebelum deploy.
Pengecualian: tabel `foto_profil` dibuat otomatis saat server menyala (lihat `Dockerfile.vercel`).

Catatan: foto profil tersimpan di database. Lampiran yang diunggah belum tersimpan permanen di Vercel.
