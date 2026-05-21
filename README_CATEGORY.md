# Dokumentasi API Kategori - Perpustakaan Penus

Endpoint ini digunakan untuk mengelola kategori buku dalam sistem.

## Endpoint Kategori

### 1. Ambil Semua Kategori
- **Method**: `GET`
- **URL**: `/api/categories`
- **Auth**: Tidak Diperlukan

### 2. Buat Kategori Baru
- **Method**: `POST`
- **URL**: `/api/categories`
- **Auth**: Tidak Diperlukan (Bisa ditambahkan middleware jika perlu)
- **Body (JSON)**:
```json
{
    "name": "Sains"
}
```

### 3. Detail Kategori
- **Method**: `GET`
- **URL**: `/api/categories/{id}`
- **Auth**: Tidak Diperlukan

### 4. Update Kategori
- **Method**: `PUT` / `PATCH`
- **URL**: `/api/categories/{id}`
- **Auth**: Tidak Diperlukan
- **Body (JSON)**:
```json
{
    "name": "Sains & Teknologi"
}
```

### 5. Hapus Kategori
- **Method**: `DELETE`
- **URL**: `/api/categories/{id}`
- **Auth**: Tidak Diperlukan

### 6. Ambil Buku Berdasarkan Kategori
- **Method**: `GET`
- **URL**: `/api/categories/{id}/books`
- **Auth**: Tidak Diperlukan
- **Deskripsi**: Menampilkan data kategori beserta daftar buku yang ada di dalamnya.

---

## Catatan Penting
- **Database**: Jika Anda baru saja memperbarui migrasi, jangan lupa jalankan `php artisan migrate:refresh` (Peringatan: ini akan menghapus data lama).
- **Relasi**: Setiap Kategori dapat memiliki banyak Buku (`hasMany`).
- **Validation**:
  - `name`: Wajib diisi, string, maksimal 255 karakter.
