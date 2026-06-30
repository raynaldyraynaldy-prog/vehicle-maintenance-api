# Newman Test Report

Tanggal pengujian: 30 Juni 2026  
Environment: Laravel development, SQLite, `http://127.0.0.1:8000/api`

## Ringkasan

| Metrik | Hasil |
|---|---:|
| Request | 16 |
| Request gagal | 0 |
| Assertion | 36 |
| Assertion gagal | 0 |
| Test script | 20 |
| Test script gagal | 0 |
| Pre-request script | 3 |
| Total durasi | 8.336 ms |
| Rata-rata response | 371,38 ms |
| Response minimum | 53 ms |
| Response maksimum | 3.777 ms |

Response maksimum terjadi pada request register pertama ketika server development
baru selesai dimulai. Seluruh endpoint menghasilkan status dan struktur JSON yang
sesuai kontrak.

## Hasil Request

| Request | Method | Status | Waktu |
|---|---|---:|---:|
| Register | POST | 201 | 3.777 ms |
| Login | POST | 200 | 996 ms |
| Me | GET | 200 | 76 ms |
| Refresh | POST | 200 | 96 ms |
| Get All Vehicles | GET | 200 | 120 ms |
| Create Vehicle | POST | 201 | 113 ms |
| Show Vehicle | GET | 200 | 57 ms |
| Update Vehicle | PUT | 200 | 77 ms |
| Get All Maintenance Records | GET | 200 | 66 ms |
| Filter by Vehicle | GET | 200 | 114 ms |
| Create Maintenance Record | POST | 201 | 126 ms |
| Show Maintenance Record | GET | 200 | 73 ms |
| Update Maintenance Record | PUT | 200 | 68 ms |
| Delete Maintenance Record | DELETE | 200 | 63 ms |
| Delete Vehicle | DELETE | 200 | 67 ms |
| Logout | POST | 200 | 53 ms |

## Alur yang Divalidasi

1. Membuat email pengguna unik melalui pre-request script.
2. Register dan login.
3. Menyimpan JWT ke environment.
4. Mengakses profil dan memperbarui JWT.
5. Membuat nomor polisi unik.
6. Menjalankan read, create, show, dan update Vehicle.
7. Membuat tanggal perawatan dan servis berikutnya secara dinamis.
8. Menjalankan read, filter, create, show, update, dan delete MaintenanceRecord.
9. Menghapus Vehicle hasil pengujian.
10. Logout dan invalidasi JWT.

Collection dapat dijalankan ulang tanpa mengubah nilai ID, token, tanggal, email,
atau nomor polisi secara manual.
