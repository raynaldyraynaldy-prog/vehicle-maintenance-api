# Vehicle Maintenance API

RESTful API Laravel 13 untuk aplikasi pencatatan perawatan kendaraan. API
menggunakan JWT, dua entitas relasional (`Vehicle` dan `MaintenanceRecord`),
validasi request, policy kepemilikan data, dan respons JSON konsisten.

## Persyaratan

- PHP 8.3 atau lebih baru
- Composer 2
- SQLite, MySQL, atau MariaDB

## Instalasi

```powershell
composer install
Copy-Item .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate
```

Konfigurasi awal menggunakan SQLite. Untuk data contoh:

```powershell
php artisan db:seed
```

Akun hasil seeder:

```text
Email    : demo@example.com
Password : password
```

## Menjalankan server

Android Emulator dapat mengakses komputer melalui `10.0.2.2`:

```powershell
php artisan serve
```

Untuk HP fisik, cari IP komputer melalui `ipconfig`, lalu jalankan:

```powershell
php artisan serve --host=192.168.1.10 --port=8000
```

Sesuaikan IP pada Flutter:

```powershell
flutter run --dart-define=API_URL=http://192.168.1.10:8000/api
```

## Database MySQL/MariaDB

Ubah `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=vehicle_maintenance
DB_USERNAME=root
DB_PASSWORD=
```

Kemudian jalankan `php artisan migrate:fresh --seed`.

## Endpoint

Dokumentasi kontrak tersedia di [docs/API.md](docs/API.md). Collection dan
environment Postman tersedia di `docs/postman/`.

## Verifikasi

```powershell
vendor\bin\pint --test
php artisan route:list --path=api
php artisan test
```

Jalankan collection melalui Newman saat server aktif:

```powershell
npx newman run docs/postman/Vehicle_Maintenance_API.postman_collection.json `
  -e docs/postman/Vehicle_Maintenance_API.postman_environment.json
```

Hasil eksekusi terakhir didokumentasikan di
[`docs/postman/NEWMAN_TEST_REPORT.md`](docs/postman/NEWMAN_TEST_REPORT.md).

Jangan commit `.env` atau `JWT_SECRET` ke repository.
