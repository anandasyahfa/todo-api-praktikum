# RESTful API To-Do List

Layanan **RESTful API To-Do List** berbasis **Laravel 13** untuk mengelola daftar tugas pribadi secara aman, lengkap dengan autentikasi token, otorisasi per-sumber daya, validasi, serta pengujian otomatis.

> **Laporan lengkap praktikum: [Buka `report.md`](report.md)**

---

## Data Diri

| Keterangan | Detail |
| :--- | :--- |
| **Nama** | Ananda Syahfa Azzara |
| **NIM** | 362558302008 |
| **Program Studi** | Sarjana Terapan Teknologi Rekayasa Perangkat Lunak (TRPL) |
| **Jurusan** | Bisnis dan Informatika |
| **Institusi** | Politeknik Negeri Banyuwangi |

---

## Tech Stack

| Komponen | Teknologi |
| :--- | :--- |
| Framework | Laravel 13 |
| Autentikasi | Laravel Sanctum (Personal Access Token) |
| Database | MySQL / MariaDB (ServBay) |
| Pengujian otomatis | PHPUnit |
| Pengujian manual | Thunder Client (VS Code) |

---

## Fitur Utama

1. **Autentikasi** berbasis token menggunakan Laravel Sanctum.
2. **Otorisasi** tingkat sumber daya dengan Laravel Policy (mencegah IDOR).
3. **CRUD** To-Do dengan Eloquent ORM dan respons JSON terstandar.
4. **Validasi** terpisah menggunakan Form Request.
5. **Unit Testing** untuk logika model dan policy.
6. **Integration Testing** untuk alur HTTP end-to-end terhadap database.

---

## Ringkasan Endpoint

| Method | Endpoint | Auth | Fungsi |
| :---: | :--- | :---: | :--- |
| `POST` | `/api/register` | ❌ | Registrasi akun dan token akses |
| `POST` | `/api/login` | ❌ | Login dan penerbitan token |
| `POST` | `/api/logout` | ✅ | Mencabut token aktif |
| `GET` | `/api/todos` | ✅ | Daftar To-Do milik pengguna |
| `POST` | `/api/todos` | ✅ | Membuat To-Do baru |
| `GET` | `/api/todos/{id}` | ✅ | Detail satu To-Do |
| `PUT` | `/api/todos/{id}` | ✅ | Memperbarui To-Do |
| `DELETE` | `/api/todos/{id}` | ✅ | Menghapus To-Do |

---

## Cara Memakai API

Sertakan header berikut pada setiap permintaan:

| Header | Nilai | Keterangan |
| :--- | :--- | :--- |
| `Accept` | `application/json` | Agar error validasi (`422`) dan otorisasi (`403`) selalu berbentuk JSON |
| `Authorization` | `Bearer <token>` | Wajib untuk endpoint bertanda ✅, token didapat dari `/api/register` atau `/api/login` |

---

## Cara Menjalankan

```bash
git clone https://github.com/anandasyahfa/todo-api-praktikum.git
cd todo-api-praktikum
composer install
cp .env.example .env
php artisan key:generate
```

Atur koneksi database di file `.env` (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), lalu jalankan:

```bash
php artisan migrate
php artisan test
```

---

## Hasil Pengujian Otomatis

Perintah `php artisan test` menghasilkan **10 test lulus (25 assertions)** dalam `1.87 s`.

| Suite | Jumlah Test | Hasil |
| :--- | :---: | :---: |
| `Tests\Unit\TodoUnitTest` | 3 | ✅ Lulus |
| `Tests\Feature\TodoIntegrationTest` | 5 | ✅ Lulus |
| `ExampleTest` (Unit dan Feature, bawaan Laravel) | 2 | ✅ Lulus |
| **Total** | **10** | **10 passed** |

---

## Dokumentasi

Penjelasan implementasi, bukti pengujian manual (9 tahap Thunder Client), bukti pengujian otomatis (PHPUnit, 10 test lulus), dan analisis hasil tersedia di **[report.md](report.md)**.
