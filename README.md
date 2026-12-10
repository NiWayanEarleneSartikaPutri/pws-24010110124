Web Service Wilayah Indonesia

Nama: Ni Wayan Earlene Sartika Putri
NIM: 24010110124
Framework: Laravel 13
Database: MySQL

1. Deskripsi Proyek

Proyek ini merupakan Web Service berbasis REST API menggunakan Laravel 13 untuk mengelola data wilayah Indonesia, meliputi Provinsi, Kota, dan Kecamatan (District).

API menyediakan operasi CRUD (Create, Read, Update, Delete) serta relasi antarwilayah.

2. Perhitungan Provinsi

Penentuan provinsi berdasarkan dua digit terakhir NIM ditambah satu.

- NIM: 24010110124
- Dua digit terakhir: 24
- Perhitungan: 24 + 1 = 25
- Provinsi: Sulawesi Utara
- Kode Provinsi: SULUT

3. Struktur Data

Province

- id
- code
- name
- created_at
- updated_at
- deleted_at

City

- id
- province_id
- code
- name
- created_at
- updated_at
- deleted_at

District

- id
- city_id
- code
- name
- created_at
- updated_at
- deleted_at

4. Daftar Endpoint API

Base URL: "http://127.0.0.1:8000/api"

Province

Method| Endpoint
GET| /provinces
POST| /provinces
GET| /provinces/{id}
PUT/PATCH| /provinces/{id}
DELETE| /provinces/{id}

City

Method| Endpoint
GET| /cities
POST| /cities
GET| /cities/{id}
PUT/PATCH| /cities/{id}
DELETE| /cities/{id}
GET| /provinces/{id}/cities

District

Method| Endpoint
GET| /districts
POST| /districts
GET| /districts/{id}
PUT/PATCH| /districts/{id}
DELETE| /districts/{id}
GET| /cities/{id}/districts

5. Fitur

- CRUD data Province, City, dan District.
- Relasi antarwilayah.
- Validasi input menggunakan Form Request.
- API Resource untuk format JSON.
- Pagination dengan batas 10 data.
- Soft Delete.
- Penanganan HTTP error 404, 409, dan 422.

6. Instalasi dan Menjalankan Proyek

1. Clone repository:
   
   "git clone https://github.com/NiWayanEarleneSartikaPutri/pws-24010110124.git"

2. Masuk ke folder proyek:
   
   "cd pws-24010110124"

3. Install dependency:
   
   "composer install"

4. Salin file konfigurasi:
   
   "copy .env.example .env"

5. Buat application key:
   
   "php artisan key:generate"

6. Atur konfigurasi database pada file ".env" dengan nama database "webservice-laravel".

7. Jalankan migration dan seeder:
   
   "php artisan migrate --seed"

8. Jalankan server:
   
   "php artisan serve"

7. Pengujian API

Pengujian endpoint dilakukan menggunakan Postman dengan metode GET, POST, PUT, PATCH, dan DELETE.

8. Repository

GitHub: https://github.com/NiWayanEarleneSartikaPutri/pws-24010110124