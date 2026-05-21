# Panduan Pengujian API Laravel - Perpustakaan Penus

Dokumentasi ini menjelaskan cara menguji endpoint API menggunakan Postman.

## Informasi Dasar
- **Base URL**: `http://localhost:8000`
- **Headers Wajib**: 
  - `Accept`: `application/json`
  - `Content-Type`: `application/json`

---

## 1. Autentikasi (Auth)

### Registrasi User Baru
- **Method**: `POST`
- **URL**: `{{BaseURL}}/api/register`
- **Body (JSON)**:
```json
    {
        "name": "User Testing",
        "email": "test@example.com",
        "password": "password123"
    }
```

### Login (Mendapatkan Token)
- **Method**: `POST`
- **URL**: `{{BaseURL}}/api/login`
- **Body (JSON)**:
```json
{
    "email": "test@example.com",
    "password": "password123"
}
```
> **PENTING**: Simpan nilai `token` dari respons login untuk digunakan di endpoint lain yang memerlukan autentikasi.

### Logout
- **Method**: `POST`
- **URL**: `{{BaseURL}}/api/logout`
- **Auth**: `Bearer Token` (Gunakan token dari login)

---

## 2. Pengelolaan Buku (CRUD Books)

### Ambil Semua Buku
- **Method**: `GET`
- **URL**: `{{BaseURL}}/api/books`

### Tambah Buku Baru (Auth Required)
- **Method**: `POST`
- **URL**: `{{BaseURL}}/api/books`
- **Auth**: `Bearer Token`
- **Body (JSON)**:
```json
{
    "judul": "Laskar Pelangi",
    "penulis": "Andrea Hirata",
    "penerbit": "Bentang Pustaka",
    "tahun_terbit": 2005,
    "status": true
}
```

### Ambil Detail Buku
- **Method**: `GET`
- **URL**: `{{BaseURL}}/api/books/{id}`

### Update Data Buku (Auth Required)
- **Method**: `PUT`
- **URL**: `{{BaseURL}}/api/books/{id}`
- **Auth**: `Bearer Token`
- **Body (JSON)**:
```json
{
    "judul": "Laskar Pelangi (Edisi Revisi)",
    "status": false
}
```

### Hapus Buku (Auth Required)
- **Method**: `DELETE`
- **URL**: `{{BaseURL}}/api/books/{id}`
- **Auth**: `Bearer Token`

---

## Tips Penggunaan Postman
1. **Header Accept**: Selalu tambahkan `Accept: application/json` di tab Headers agar Laravel selalu mengembalikan respons dalam format JSON (bukan HTML).
2. **Bearer Token**: Di Postman, buka tab **Auth**, pilih **Bearer Token**, dan masukkan token yang didapat dari API Login.
3. **Swagger**: Anda juga bisa melihat dokumentasi interaktif di `http://localhost:8000/api/documentation` (Jika sudah menjalankan generate swagger).
