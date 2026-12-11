# Web Service - Tugas 1 dan 2

**Nama:** [I Dewa Gde Dannyswara]  
**NIM:** 24010110069  
**Provinsi:** Maluku Utara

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