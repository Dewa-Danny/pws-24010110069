**Nama:** I Dewa Gde Dannyswara  
**NIM:** 24010110069  
**Provinsi:** Maluku Utara

# Web Service - Tugas 1 dan 2

## Perhitungan Provinsi

- Dua digit terakhir NIM: 69
- Perhitungan: (69 mod 38) + 1 = 32
- Nomor provinsi: 32
- Provinsi: Maluku Utara
- Kode Kemendagri: 82

## API City

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/cities` | Menampilkan seluruh City |
| GET | `/api/provinces/{province}/cities` | Menampilkan City berdasarkan Province |
| GET | `/api/cities/{city}` | Detail City |
| POST | `/api/cities` | Menambahkan City |
| PUT/PATCH | `/api/cities/{city}` | Memperbarui City |
| DELETE | `/api/cities/{city}` | Menghapus City |

## API District

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | `/api/districts` | Menampilkan seluruh District |
| GET | `/api/cities/{city}/districts` | Menampilkan District berdasarkan City |
| GET | `/api/districts/{district}` | Detail District |
| POST | `/api/districts` | Menambahkan District |
| PUT/PATCH | `/api/districts/{district}` | Memperbarui District |
| DELETE | `/api/districts/{district}` | Menghapus District |

## Ketentuan

- Data City dan District menggunakan Soft Deletes.
- City yang masih memiliki District tidak dapat dihapus.
- Province yang masih memiliki City tidak dapat dihapus.
- Endpoint menggunakan validasi request dan JSON response.
- Data ditampilkan menggunakan pagination sebanyak 10 data per halaman.

## Menjalankan Project

```bash
php artisan migrate
php artisan db:seed
php artisan serve
```

# Web Service - Tugas 3

| Endpoint | Tanpa token | user | operator | admin |
|---|---|---|---|---|
| GET semua endpoint provinces, cities, districts | 401 | 200 | 200 | 200 |
| POST, PUT, PATCH, DELETE /api/provinces | 401 | 403 | 403 | ✓ |
| POST, PUT, PATCH, DELETE /api/cities dan /api/districts | 401 | 403 | ✓ | ✓ |
| POST /api/cities/{id}/restore dan /api/districts/{id}/restore | 401 | 403 | 403 | ✓ |

## Restore berhasil (200)

`POST /api/cities/6/restore` (admin)

```json
{
    "data": {
        "id": 6,
        "province_id": 1,
        "code": "99.99",
        "name": "KOTA PENGUJIAN",
        "created_at": "2026-12-24T15:06:05.000000Z",
        "updated_at": "2026-12-24T15:48:34.000000Z"
    }
}
```

## Restore ditolak (409)

`POST /api/cities/7/restore` (admin)

```json
{
    "message": "Province is deleted."
}
```