# Tutorial Testing API Laravel dengan Postman

Dokumen ini akan membantu kamu melakukan setup di Editor (VS Code / Android Studio) dan cara testing API menggunakan Postman.

## 1. Setup di Editor (Studio)
Karena kamu sudah menjalankan `php artisan serve`, berarti langkah awal sudah benar. Berikut ringkasannya:

*   **Buka Folder Project:** Pastikan folder `laravel-api-main` sudah terbuka di Editor kamu.
*   **Cek File `.env`:** 
    *   Pastikan `DB_DATABASE=rasapos` (sesuaikan dengan nama database di MySQL kamu).
    *   Pastikan MySQL di XAMPP sudah menyala.
*   **Jalankan Database (Jika belum):**
    Di terminal Editor, ketik:
    ```bash
    php artisan migrate
    ```
    *(Jika muncul error "Database rasapos does not exist", pilih **Yes** untuk membuatnya)*

---

## 2. Setup di Postman
Buka Postman dan ikuti langkah berikut:

### A. Persiapan URL
URL default Laravel adalah: `http://127.0.0.1:8000`
Setiap route API di Laravel otomatis ditambah awalan `/api`. 
Jadi URL dasarnya adalah: `http://127.0.0.1:8000/api`

### B. Cara Test Register (Daftar Akun)
1.  Klik tombol **+** (New Request).
2.  Ganti `GET` menjadi **`POST`**.
3.  Masukkan URL: `http://127.0.0.1:8000/api/register`
4.  Klik Tab **Body** -> Pilih **raw** -> Pilih **JSON**.
5.  Masukkan data contoh:
    ```json
    {
        "name": "User Baru",
        "email": "user@gmail.com",
        "password": "password123",
        "password_confirmation": "password123"
    }
    ```
6.  Klik **Send**.

### C. Cara Test Login
1.  Buat Request baru, pilih **`POST`**.
2.  URL: `http://127.0.0.1:8000/api/login`
3.  Klik Tab **Body** -> **raw** -> **JSON**.
4.  Masukkan data:
    ```json
    {
        "email": "user@gmail.com",
        "password": "password123"
    }
    ```
5.  Klik **Send**. 
6.  **PENTING:** Jika berhasil, kamu akan dapat `token`. Copy token tersebut untuk akses route yang diproteksi.

### D. Cara Akses Route yang Butuh Login (Auth)
Contohnya untuk ambil data user atau logout:
1.  Pilih Method (GET/POST) dan masukkan URL (misal: `http://127.0.0.1:8000/api/user`).
2.  Klik Tab **Auth**.
3.  Pilih **Bearer Token**.
4.  Paste Token yang kamu dapat dari Login tadi.
5.  Klik **Send**.

---

## 3. Daftar Endpoint Tersedia
Berdasarkan file `routes/api.php` kamu:

| Fitur | Method | URL | Keterangan |
| :--- | :--- | :--- | :--- |
| **Auth** | POST | `/api/register` | Daftar user baru |
| | POST | `/api/login` | Masuk & dapat token |
| | POST | `/api/logout` | Keluar (Butuh Token) |
| **Books** | GET | `/api/books` | Lihat semua buku |
| | POST | `/api/books` | Tambah buku baru |
| | GET | `/api/books/{id}` | Lihat detail buku |
| **Categories** | GET | `/api/categories` | Lihat kategori |
| | POST | `/api/categories` | Tambah kategori |

---

## Tips Tambahan
*   Selalu tambahkan Header `Accept: application/json` di tab **Headers** Postman agar pesan error yang muncul berupa format JSON, bukan halaman HTML.
*   Jika `php artisan serve` mati, jangan lupa jalankan lagi di terminal.
