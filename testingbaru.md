# Panduan Lengkap Testing CRUD API (Books & Categories)

File ini berisi cara ngetes Create, Read, Update, dan Delete untuk project kamu.

## 1. Persiapan Awal
*   **Base URL:** `http://127.0.0.1:8000/api`
*   **Headers Penting:** Di setiap request Postman, pastikan tambahkan:
    *   `Accept`: `application/json`
*   **Auth (PENTING):** Untuk method **POST, PUT, DELETE** pada Books, kamu harus Login dulu dan masukkan Token di tab **Auth -> Bearer Token**.

---

## 2. CRUD Categories (Kategori)

### [CREATE] Tambah Kategori
*   **Method:** `POST`
*   **URL:** `{{BaseURL}}/categories`
*   **Body (JSON):**
    ```json
    {
        "name": "Teknologi"
    }
    ```

### [READ] Lihat Semua Kategori
*   **Method:** `GET`
*   **URL:** `{{BaseURL}}/categories`

### [UPDATE] Edit Kategori
*   **Method:** `PUT` (atau PATCH)
*   **URL:** `{{BaseURL}}/categories/{id}`  *(Ganti {id} dengan angka, misal: 1)*
*   **Body (JSON):**
    ```json
    {
        "name": "Teknologi & Komputer"
    }
    ```

### [DELETE] Hapus Kategori
*   **Method:** `DELETE`
*   **URL:** `{{BaseURL}}/categories/{id}`

---

## 3. CRUD Books (Buku)

### [CREATE] Tambah Buku (Butuh Token Login)
*   **Method:** `POST`
*   **URL:** `{{BaseURL}}/books`
*   **Body (JSON):**
    ```json
    {
        "judul": "Belajar Laravel API",
        "penerbit": "Gramedia",
        "penulis": "Iki",
        "tahun_terbit": 2024,
        "status": true,
        "category_id": 1
    }
    ```

### [READ] Lihat Semua Buku
*   **Method:** `GET`
*   **URL:** `{{BaseURL}}/books`

### [READ DETAIL] Lihat 1 Buku Saja
*   **Method:** `GET`
*   **URL:** `{{BaseURL}}/books/{id}`

### [UPDATE] Edit Buku (Butuh Token Login)
*   **Method:** `PUT`
*   **URL:** `{{BaseURL}}/books/{id}`
*   **Body (JSON):**
    ```json
    {
        "judul": "Belajar Laravel API (Edisi Revisi)",
        "tahun_terbit": 2025
    }
    ```

### [DELETE] Hapus Buku (Butuh Token Login)
*   **Method:** `DELETE`
*   **URL:** `{{BaseURL}}/books/{id}`

---

## Cara Cepat dapet ID
Kalau kamu bingung `{id}` itu dapet dari mana, setiap kali kamu melakukan **GET** (Lihat Semua), nanti akan muncul list data. Di situ ada field `"id": 1`, nah angka itu yang kamu masukkan ke URL untuk Update atau Delete.
