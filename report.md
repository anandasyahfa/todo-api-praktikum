# Laporan Praktikum Pengembangan API: RESTful API To-Do List

[⬅ Kembali ke README](README.md)

## Data Diri

| Keterangan | Detail |
| :--- | :--- |
| **Nama** | Ananda Syahfa Azzara |
| **NIM** | 362558302008 |
| **Program Studi** | Sarjana Terapan Teknologi Rekayasa Perangkat Lunak (TRPL) |
| **Jurusan** | Bisnis dan Informatika |
| **Institusi** | Politeknik Negeri Banyuwangi |
| **Repositori Publik** | [https://github.com/anandasyahfa/todo-api-praktikum.git](https://github.com/anandasyahfa/todo-api-praktikum.git) |
| **Tech Stack** | Laravel 13, Laravel Sanctum, MySQL/MariaDB (ServBay), PHPUnit, Thunder Client |

---

## Daftar Isi

1. [Deskripsi Proyek](#1-deskripsi-proyek)
2. [Spesifikasi Endpoint API](#2-spesifikasi-endpoint-api)
3. [Penjelasan Implementasi Fitur](#3-penjelasan-implementasi-fitur)
4. [Dokumentasi dan Analisis Hasil Pengujian API](#4-dokumentasi-dan-analisis-hasil-pengujian-api-thunder-client)
5. [Cara Menjalankan Proyek](#5-cara-menjalankan-proyek-dan-pengujian-otomatis)

---

## 1. Deskripsi Proyek

Proyek ini merupakan implementasi layanan **RESTful API To-Do List** berbasis framework **Laravel** yang dijalankan pada lingkungan server lokal **ServBay** . Aplikasi dirancang untuk mengelola daftar tugas (*to-do*) pribadi secara aman dengan menerapkan enam komponen utama arsitektur API modern:

1. **Autentikasi** berbasis *Personal Access Token* menggunakan **Laravel Sanctum**.
2. **Otorisasi** tingkat sumber daya (*resource-level authorization*) menggunakan **Laravel Policy** untuk mencegah akses lintas pengguna (*IDOR*).
3. **CRUD** (*Create, Read, Update, Delete*) menggunakan Eloquent ORM dan respons JSON terstandar.
4. **Validasi** terpisah menggunakan kelas **Form Request** untuk menjaga integritas data masukan.
5. **Unit Testing** untuk menguji logika model dan kebijakan akses secara terisolasi.
6. **Integration Testing** untuk menguji alur komunikasi HTTP API secara menyeluruh (*end-to-end*) terhadap database.

---

## 2. Spesifikasi Endpoint API

| Method | Endpoint | Auth (`Bearer`) | Fungsi | Status Sukses / Gagal |
| :---: | :--- | :---: | :--- | :--- |
| `POST` | `/api/register` | Tidak | Mendaftarkan akun baru dan menghasilkan token akses | `201 Created` / `422` |
| `POST` | `/api/login` | Tidak | Autentikasi pengguna dan menerbitkan token baru | `200 OK` / `422` |
| `POST` | `/api/logout` | Ya | Mencabut (*revoke*) token akses yang sedang aktif | `200 OK` / `401` |
| `GET` | `/api/todos` | Ya | Mengambil seluruh To-Do milik pengguna yang login | `200 OK` / `401` |
| `POST` | `/api/todos` | Ya | Membuat To-Do baru yang terikat dengan `user_id` | `201 Created` / `422` |
| `GET` | `/api/todos/{id}` | Ya | Mengambil detail satu To-Do berdasarkan ID | `200 OK` / `403` / `404` |
| `PUT` | `/api/todos/{id}` | Ya | Memperbarui judul, deskripsi, atau status selesai | `200 OK` / `403` / `422` |
| `DELETE` | `/api/todos/{id}` | Ya | Menghapus To-Do tertentu dari database | `200 OK` / `403` / `404` |

---

## 3. Penjelasan Implementasi Fitur

### 3.1. Autentikasi (`AuthController.php` dan Laravel Sanctum)

Sistem autentikasi diimplementasikan tanpa *session/cookie* menggunakan **Laravel Sanctum**. Pada `AuthController.php`, method `register()` melakukan validasi identitas, mengenkripsi kata sandi dengan `Hash::make()`, menyimpan data ke tabel `users`, lalu memanggil `$user->createToken('auth_token')->plainTextToken`.

Seluruh rute di dalam grup `Route::middleware('auth:sanctum')` pada `routes/api.php` mewajibkan header `Authorization: Bearer <token>`. Permintaan tanpa token valid otomatis ditolak dengan status `401 Unauthorized`.

### 3.2. Otorisasi (`TodoPolicy.php`)

Untuk mencegah pengguna mengakses atau memanipulasi To-Do milik pengguna lain (*Insecure Direct Object Reference*), diterapkan `TodoPolicy` yang memeriksa kecocokan pemilik pada method `view()`, `update()`, dan `delete()`:

```php
return $user->id === $todo->user_id;
```

Di dalam `TodoController.php`, pemanggilan `$this->authorize('update', $todo)` dan `$this->authorize('delete', $todo)` langsung melempar `AccessDeniedHttpException` (`403 Forbidden`) apabila `user_id` tidak sesuai.

### 3.3. CRUD (`TodoController.php`)

Operasi data dijalankan melalui relasi Eloquent `$request->user()->todos()` sehingga setiap data baru otomatis berelasi dengan pengguna yang terautentikasi.

| Operasi | Method | Perilaku |
| :--- | :--- | :--- |
| **Create** | `store` | Menyimpan data baru dan mengembalikan `201 Created` |
| **Read** | `index`, `show` | Menampilkan daftar terbaru (`latest()->get()`) atau detail spesifik dengan `200 OK` |
| **Update** | `update` | Memperbarui atribut yang dikirim dan mengembalikan objek terbaru dengan `200 OK` |
| **Delete** | `destroy` | Menghapus baris dari tabel `todos` dan mengembalikan pesan konfirmasi dengan `200 OK` |

### 3.4. Validasi (`StoreTodoRequest.php` dan `UpdateTodoRequest.php`)

Aturan validasi dipisahkan dari controller ke dalam kelas *Form Request* agar kode tetap bersih (*Single Responsibility*).

| Field | Aturan |
| :--- | :--- |
| `title` | Wajib diisi (`required` saat create, `sometimes\|required` saat update), `string`, minimal `3` dan maksimal `150` karakter |
| `description` | Opsional (`nullable`), `string`, maksimal `1000` karakter |
| `is_completed` | Opsional (`sometimes`), `boolean` |

Apabila masukan melanggar aturan tersebut, Laravel menghentikan eksekusi sebelum masuk ke controller dan mengirim respons JSON berstatus `422 Unprocessable Content`.

### 3.5. Unit Testing (`tests/Unit/TodoUnitTest.php`)

Unit testing menguji logika internal aplikasi secara terisolasi, tanpa ketergantungan pada lapisan HTTP maupun koneksi database.

| No | Nama Test | Tujuan |
| :---: | :--- | :--- |
| 1 | `test_status_label_returns_selesai_when_completed` | Memastikan *accessor* `status_label` pada model `Todo` mengembalikan `"Selesai"` ketika `is_completed` bernilai `true` |
| 2 | `test_status_label_returns_belum_selesai_when_incomplete` | Memastikan `status_label` mengembalikan `"Belum Selesai"` ketika `is_completed` bernilai `false` |
| 3 | `test_policy_denies_other_user_from_updating_todo` | Memastikan `TodoPolicy::update()` mengembalikan `true` bagi pemilik sah (`id = 1`) dan `false` bagi pengguna lain (`id = 2`) |

### 3.6. Integration Testing (`tests/Feature/TodoIntegrationTest.php`)

Integration testing menggunakan trait `RefreshDatabase` dan `Laravel\Sanctum\Sanctum` untuk menguji sinergi antara Routing, Middleware, Request Validation, Policy, Controller, dan Database.

| No | Nama Test | Tujuan |
| :---: | :--- | :--- |
| 1 | `test_user_can_register_and_login` | Menguji siklus pendaftaran hingga login menghasilkan `access_token` yang valid |
| 2 | `test_unauthenticated_user_cannot_access_todos` | Memverifikasi penolakan akses (`401`) bagi klien tanpa token |
| 3 | `test_validation_fails_when_title_is_missing_or_too_short` | Memverifikasi error validasi (`422`) saat judul kurang dari 3 karakter |
| 4 | `test_authenticated_user_can_perform_crud_on_own_todo` | Menguji siklus Create (`201`), Read (`200`), Update (`200`), hingga Delete (`200`) dan memastikan data terhapus (`assertDatabaseMissing`) |
| 5 | `test_user_cannot_modify_or_delete_another_users_todo` | Menguji proteksi otorisasi (`403`) saat pengguna lain mengakses, mengubah, atau menghapus data milik pemilik sah |

---

## 4. Dokumentasi dan Analisis Hasil Pengujian API (Thunder Client)

Berikut bukti dan analisis dari 9 tahapan pengujian fungsional endpoint API menggunakan ekstensi **Thunder Client** pada VS Code.

### 4.1. Registrasi Pengguna Pertama (`POST /api/register`)

![Bukti 1 - Register User 1](gambar1.png)

**Analisis:** Permintaan `POST` dikirim ke `https://todo-api-praktikum.servbay.demo/api/register` dengan payload JSON berisi nama (`Ananda Syahfa Azzara`), email (`ananda@test.com`), serta kata sandi. Server berhasil menyimpan akun baru dengan `id: 1`, mengembalikan status **`201 Created`** (`956 ms`), dan menerbitkan token Sanctum bertipe `Bearer`.

---

### 4.2. Konfigurasi Bearer Token pada Tab Auth

![Bukti 2 - Konfigurasi Bearer Token](gambar2.png)

**Analisis:** Sebelum mengakses endpoint terproteksi `/api/todos`, token akses User 1 dimasukkan ke tab **Auth → Bearer**. Hal ini memastikan setiap permintaan berikutnya menyertakan header otorisasi yang valid agar lolos dari middleware `auth:sanctum`.

---

### 4.3. Create Data To-Do (`POST /api/todos`)

![Bukti 3 - Create Todo](gambar3.png)

**Analisis:** Permintaan `POST` dikirim dengan body JSON berisi `title: "Menyelesaikan Laporan Praktikum API"` dan `description: "Menyiapkan dokumentasi Markdown dan push ke GitHub"`. Server membuat entri baru dengan `id: 1` yang otomatis terhubung ke `user_id: 1`, dengan status **`201 Created`** (`546 ms`).

---

### 4.4. Read Daftar To-Do (`GET /api/todos`)

![Bukti 4 - Read Todos](gambar4.png)

**Analisis:** Permintaan `GET` ke `https://todo-api-praktikum.servbay.demo/api/todos` menggunakan token User 1 mengembalikan status **`200 OK`** (`534 ms`). Respons JSON menampilkan array `data` berisi daftar tugas milik User 1 dengan status awal `"is_completed": false`.

---

### 4.5. Update Data To-Do (`PUT /api/todos/1`)

![Bukti 5 - Update Todo](gambar5.png)

**Analisis:** Permintaan `PUT` dikirim ke `/api/todos/1` untuk mengubah judul menjadi `"Menyelesaikan Laporan Praktikum API (Selesai)"` dan menandai `"is_completed": true`. Server memverifikasi kepemilikan melalui `TodoPolicy`, memperbarui record, dan mengembalikan status **`200 OK`** (`587 ms`) beserta data terbaru.

---

### 4.6. Input Validation (`POST /api/todos` dengan Input Tidak Valid)

![Bukti 6 - Validation Error 422](gambar6.png)

**Analisis:** Pengujian negatif dilakukan dengan mengirim `"title": "ab"` (2 karakter, melanggar aturan `min:3` pada `StoreTodoRequest`). Server menolak dengan status **`422 Unprocessable Content`** (`512 ms`) dan pesan terstruktur: `"The title field must be at least 3 characters."`.

---

### 4.7. Registrasi Pengguna Kedua untuk Simulasi Lintas Akun (`POST /api/register`)

![Bukti 7 - Register User 2](gambar7.png)

**Analisis:** Untuk menguji keamanan otorisasi antar-pengguna, dibuat akun kedua dengan email `syahfa@test.com`. Server membuat akun dengan `id: 2`, mengembalikan status **`201 Created`** (`882 ms`), dan menerbitkan token baru.

---

### 4.8. Otorisasi Lintas Pengguna (`DELETE /api/todos/1` oleh User 2)

![Bukti 8 - Authorization Error 403](gambar8.png)

**Analisis:** Dengan token User 2 (`id: 2`), dikirim permintaan `DELETE` ke `/api/todos/1` yang dimiliki User 1 (`id: 1`). `TodoPolicy` mendeteksi ketidaksesuaian `user_id` dan memblokir aksi dengan `AccessDeniedHttpException` berstatus **`403 Forbidden`** (`487 ms`) serta pesan `"This action is unauthorized."`.

---

### 4.9. Delete Data To-Do oleh Pemilik Sah (`DELETE /api/todos/1` oleh User 1)

![Bukti 9 - Delete Todo Sukses](gambar9.png)

**Analisis:** Setelah token dikembalikan ke milik User 1, permintaan `DELETE` ke `/api/todos/1` lolos otorisasi `TodoPolicy`. Server menghapus item dari database dan mengembalikan status **`200 OK`** (`513 ms`) dengan pesan `"To-Do berhasil dihapus"`.

---

### Ringkasan Hasil Pengujian

| No | Skenario | Endpoint | Status | Waktu |
| :---: | :--- | :--- | :---: | :---: |
| 1 | Registrasi User 1 | `POST /api/register` | `201` | 956 ms |
| 2 | Konfigurasi Bearer Token | - | - | - |
| 3 | Create To-Do | `POST /api/todos` | `201` | 546 ms |
| 4 | Read daftar To-Do | `GET /api/todos` | `200` | 534 ms |
| 5 | Update To-Do | `PUT /api/todos/1` | `200` | 587 ms |
| 6 | Validasi gagal (`title` < 3 karakter) | `POST /api/todos` | `422` | 512 ms |
| 7 | Registrasi User 2 | `POST /api/register` | `201` | 882 ms |
| 8 | Hapus data milik orang lain | `DELETE /api/todos/1` | `403` | 487 ms |
| 9 | Hapus data milik sendiri | `DELETE /api/todos/1` | `200` | 513 ms |

---

## 5. Cara Menjalankan Proyek dan Pengujian Otomatis

```bash
git clone https://github.com/anandasyahfa/todo-api-praktikum.git
cd todo-api-praktikum
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan test
```

### Metode Pengujian Endpoint dengan extension Thunder Client (VS Code)

Pengujian fungsional seluruh endpoint dilakukan secara interaktif menggunakan ekstensi **Thunder Client** di **Visual Studio Code** yang terhubung ke virtual host lokal **ServBay** (`https://todo-api-praktikum.servbay.demo`).

| Tahap | Konfigurasi | Penjelasan |
| :---: | :--- | :--- |
| 1 | **Protokol HTTPS** | Seluruh permintaan diarahkan ke `https://todo-api-praktikum.servbay.demo/api/...` agar metode `POST`, `PUT`, `DELETE` tidak berubah menjadi `GET` akibat *redirect* SSL pada ServBay |
| 2 | **Header `Accept: application/json`** | Diatur pada setiap *request* agar Laravel selalu merespons JSON terstandar, termasuk saat error validasi (`422`) maupun pelanggaran otorisasi (`403`) |
| 3 | **Bearer Token** | Token dari proses registrasi dimasukkan pada tab **Auth → Bearer** sehingga header `Authorization` terkirim otomatis |
| 4 | **Body → JSON** | Data masukan untuk registrasi, create, update, dan simulasi input tidak valid dikirim melalui tab **Body** dengan format raw **JSON** |
