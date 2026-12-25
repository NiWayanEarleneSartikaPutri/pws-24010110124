# Web Service Wilayah Indonesia

**Nama:** Ni Wayan Earlene Sartika Putri  
**NIM:** 24010110124  
**Framework:** Laravel 13  
**Database:** MySQL

## 1. Deskripsi Proyek

Proyek ini merupakan Web Service berbasis REST API menggunakan Laravel 13 untuk mengelola data wilayah Indonesia, meliputi Provinsi (Province), Kota (City), dan Kecamatan (District).

API menyediakan operasi CRUD (Create, Read, Update, Delete), autentikasi menggunakan JWT, pembagian hak akses berdasarkan role pengguna, serta fitur Soft Delete dan Restore data.

## 2. Perhitungan Provinsi

Penentuan provinsi berdasarkan dua digit terakhir NIM ditambah satu.

- NIM: 24010110124
- Dua digit terakhir: 24
- Perhitungan: 24 + 1 = 25
- Provinsi: Sulawesi Utara
- Kode Provinsi: SULUT

## 3. Struktur Data

### Province

- id
- code
- name
- created_at
- updated_at
- deleted_at

### City

- id
- province_id
- code
- name
- created_at
- updated_at
- deleted_at

### District

- id
- city_id
- code
- name
- created_at
- updated_at
- deleted_at

### User

- id
- name
- email
- password
- role
- created_at
- updated_at

## 4. Daftar Endpoint API

Base URL:

`http://127.0.0.1:8000/api`

### Authentication

| Method | Endpoint | Keterangan |
|---|---|---|
| POST | /auth/login | Login pengguna |
| POST | /auth/logout | Logout pengguna |
| GET | /auth/me | Informasi pengguna login |
| POST | /auth/refresh | Refresh JWT token |

### Province

| Method | Endpoint |
|---|---|
| GET | /provinces |
| POST | /provinces |
| GET | /provinces/{id} |
| PUT/PATCH | /provinces/{id} |
| DELETE | /provinces/{id} |

### City

| Method | Endpoint |
|---|---|
| GET | /cities |
| POST | /provinces/{province}/cities |
| GET | /cities/{id} |
| PUT/PATCH | /cities/{id} |
| DELETE | /cities/{id} |
| GET | /provinces/{province}/cities |
| POST | /cities/{id}/restore |

### District

| Method | Endpoint |
|---|---|
| GET | /districts |
| POST | /cities/{city}/districts |
| GET | /districts/{id} |
| PUT/PATCH | /districts/{id} |
| DELETE | /districts/{id} |
| GET | /cities/{city}/districts |
| POST | /districts/{id}/restore |

## 5. Autentikasi dan Hak Akses

API menggunakan JWT (JSON Web Token) sebagai mekanisme autentikasi.

Pengguna harus melakukan login terlebih dahulu untuk mendapatkan token. Token digunakan pada request berikutnya melalui header:

`Authorization: Bearer {token}`

### Akun Pengguna

| Role | Email | Password |
|---|---|---|
| Admin | admin@example.com | admin123 |
| Operator | operator@example.com | operator123 |
| User | user@example.com | user123 |

### Matriks Hak Akses

| Aktivitas | Admin | Operator | User |
|---|---|---|---|
| Login | Ya | Ya | Ya |
| Melihat data wilayah | Ya | Ya | Ya |
| Menambah Province | Ya | Tidak | Tidak |
| Mengubah Province | Ya | Tidak | Tidak |
| Menghapus Province | Ya | Tidak | Tidak |
| Mengelola City | Ya | Ya | Tidak |
| Mengelola District | Ya | Ya | Tidak |
| Restore City | Ya | Tidak | Tidak |
| Restore District | Ya | Tidak | Tidak |

Hak akses diterapkan menggunakan Laravel Gate dan middleware `can:` pada route.

Gate yang digunakan:

- `manage-provinces`
- `manage-regions`
- `restore-regions`

## 6. Fitur

- CRUD data Province, City, dan District.
- Relasi antarwilayah.
- Autentikasi JWT.
- Role Admin, Operator, dan User.
- Authorization menggunakan Laravel Gate.
- Validasi input menggunakan Form Request.
- API Resource untuk format JSON.
- Pagination dengan batas 10 data.
- Soft Delete.
- Restore data City dan District.
- Penanganan HTTP error 401, 403, 404, 409, dan 422.

## 7. Fitur Restore

Fitur Restore digunakan untuk mengembalikan data yang sebelumnya telah dihapus menggunakan Soft Delete.

### Restore City

Endpoint:

`POST /api/cities/{id}/restore`

Ketentuan:

- Hanya Admin yang dapat melakukan restore.
- City hanya dapat dikembalikan jika Province induknya masih aktif.
- Jika Province telah dihapus, API mengembalikan HTTP 409 dengan pesan `Province is deleted.`

Contoh hasil restore berhasil:

Request:

`POST /api/cities/5/restore`

Authorization menggunakan token Admin.

Hasil: HTTP 200 OK.

Contoh kondisi konflik:

Jika City yang akan dikembalikan memiliki Province induk yang sudah dihapus, API mengembalikan:

**HTTP 409 Conflict**

```json
{
    "message": "Province is deleted."
}
```

### Restore District

Endpoint:

`POST /api/districts/{id}/restore`

Ketentuan:

- Hanya Admin yang dapat melakukan restore.
- District hanya dapat dikembalikan jika City induknya masih aktif.
- Jika City telah dihapus, API mengembalikan HTTP 409 dengan pesan `City is deleted.`

Contoh hasil restore berhasil:

Request:

`POST /api/districts/9/restore`

Authorization menggunakan token Admin.

Hasil: HTTP 200 OK.

Contoh kondisi konflik:

Jika District yang akan dikembalikan memiliki City induk yang sudah dihapus, API mengembalikan:

**HTTP 409 Conflict**

```json
{
    "message": "City is deleted."
}
```

### Hasil Pengujian HTTP 409

Pengujian dilakukan menggunakan data sementara melalui Postman dengan akun Admin.

| Pengujian | Endpoint | Hasil |
|---|---|---|
| Restore City ketika Province terhapus | POST /api/cities/6/restore | 409 Conflict |
| Restore District ketika City terhapus | POST /api/districts/10/restore | 409 Conflict |

Kedua pengujian berhasil menampilkan pesan response sesuai kondisi induk data yang telah dihapus.

Data sementara yang digunakan untuk pengujian telah dibersihkan setelah pengujian selesai.

## 8. Instalasi dan Menjalankan Proyek

1. Clone repository:

`git clone https://github.com/NiWayanEarleneSartikaPutri/pws-24010110124.git`

2. Masuk ke folder proyek:

`cd pws-24010110124`

3. Install dependency:

`composer install`

4. Salin file konfigurasi:

`copy .env.example .env`

5. Buat application key:

`php artisan key:generate`

6. Atur konfigurasi database pada file `.env` dengan nama database `webservice-laravel`.

7. Buat JWT secret:

`php artisan jwt:secret`

8. Jalankan migration dan seeder:

`php artisan migrate --seed`

9. Jalankan server:

`php artisan serve`

## 9. Pengujian API

Pengujian endpoint dilakukan menggunakan Postman dengan metode GET, POST, PUT, PATCH, dan DELETE.

Pengujian meliputi:

- Login dan pengambilan JWT token.
- Pengujian endpoint menggunakan Bearer Token.
- Pengujian hak akses Admin, Operator, dan User.
- Pengujian CRUD Province, City, dan District.
- Pengujian relasi antarwilayah.
- Pengujian Soft Delete dan Restore.
- Pengujian response HTTP berdasarkan kondisi request.
- Pengujian HTTP 409 ketika data induk masih terhapus.

## 10. Repository

GitHub:

[https://github.com/NiWayanEarleneSartikaPutri/pws-24010110124](https://github.com/NiWayanEarleneSartikaPutri/pws-24010110124)