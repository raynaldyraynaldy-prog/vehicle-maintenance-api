# API Contract

Base URL development:

```text
http://127.0.0.1:8000/api
```

Semua request dan response menggunakan JSON. Endpoint terproteksi membutuhkan:

```http
Accept: application/json
Authorization: Bearer <token>
```

## Authentication

| Method | Endpoint | Auth |
|---|---|---|
| POST | `/auth/register` | Tidak |
| POST | `/auth/login` | Tidak |
| GET | `/auth/me` | Ya |
| POST | `/auth/refresh` | Ya |
| POST | `/auth/logout` | Ya |

Body register:

```json
{
  "name": "Demo User",
  "email": "demo@example.com",
  "password": "password",
  "password_confirmation": "password"
}
```

Body login:

```json
{
  "email": "demo@example.com",
  "password": "password"
}
```

## Vehicles

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/vehicles` | Daftar kendaraan pengguna |
| POST | `/vehicles` | Membuat kendaraan |
| GET | `/vehicles/{id}` | Detail kendaraan |
| PUT | `/vehicles/{id}` | Memperbarui kendaraan |
| DELETE | `/vehicles/{id}` | Menghapus kendaraan dan riwayatnya |

Payload create/update:

```json
{
  "name": "Mobil Keluarga",
  "vehicle_type": "car",
  "brand": "Toyota",
  "model": "Avanza",
  "license_plate": "DD 1234 AB",
  "production_year": 2022
}
```

`vehicle_type` menerima `car` atau `motorcycle`.

## Maintenance Records

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/maintenance-records` | Semua riwayat milik pengguna |
| GET | `/maintenance-records?vehicle_id={id}` | Filter per kendaraan |
| POST | `/maintenance-records` | Membuat catatan |
| GET | `/maintenance-records/{id}` | Detail catatan |
| PUT | `/maintenance-records/{id}` | Memperbarui catatan |
| DELETE | `/maintenance-records/{id}` | Menghapus catatan |

Payload create/update:

```json
{
  "vehicle_id": 1,
  "maintenance_date": "2026-06-29",
  "maintenance_type": "oil_change",
  "description": "Ganti oli mesin dan filter.",
  "cost": 350000,
  "odometer": 25000,
  "next_service_date": "2026-12-29"
}
```

Jenis perawatan:

- `routine_service`
- `oil_change`
- `repair`
- `inspection`
- `other`

## Response

Sukses:

```json
{
  "success": true,
  "message": "Vehicle created successfully.",
  "data": {}
}
```

Validasi gagal (`422`):

```json
{
  "success": false,
  "message": "Validation failed.",
  "errors": {
    "name": ["The name field is required."]
  }
}
```

Status lain: `401` tanpa token, `403` bukan pemilik, dan `404` data tidak ada.
