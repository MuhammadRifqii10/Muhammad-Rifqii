# DOKUMENTASI API NEWS PORTAL - CATEGORY ENDPOINT

Dokumentasi ini menjelaskan penggunaan API untuk fitur Kategori (Category) pada project News Portal.

---

## Base URL

http://localhost:8000/api/

---

## ENDPOINT CATEGORY

---

### 1. GET /category

#### Deskripsi  
Mengambil semua data kategori

#### Request  
GET /api/category

#### Response Success (200)

```json
{
  "status": true,
  "message": "Berhasil",
  "data": [
    {
      "id": 1,
      "name": "Olahraga",
      "created_at": "2026-01-01T00:00:00.000000Z",
      "updated_at": "2026-01-01T00:00:00.000000Z"
    }
  ]
}

Response Error (404)
{
  "status": false,
  "message": "Data tidak ditemukan"
}

GET /category/{id}
Deskripsi

Mengambil detail kategori berdasarkan ID

Request

GET /api/category/1
{
  "status": true,
  "message": "Berhasil",
  "data": {
    "id": 1,
    "name": "Olahraga",
    "created_at": "2026-01-01T00:00:00.000000Z",
    "updated_at": "2026-01-01T00:00:00.000000Z"
  }
}
Response Error (404)
{
  "status": false,
  "message": "Data tidak ditemukan"
}
POST /category
Deskripsi

Menambahkan kategori baru

Request

POST /api/category

Body (JSON)
{
  "name": "Pendidikan"
}

Response Success (200)
{
  "status": true,
  "message": "Berhasil",
  "data": {
    "id": 2,
    "name": "Pendidikan",
    "created_at": "2026-01-01T00:00:00.000000Z",
    "updated_at": "2026-01-01T00:00:00.000000Z"
  }
}

Response Error (400)
{
  "status": false,
  "message": "Gagal, nama kategori tidak boleh kosong"
}

UT /category/{id}
Deskripsi

Mengupdate data kategori

Request

PUT /api/category/1

Body (JSON)
{
  "name": "Kategori Update"
}

Response Success (200)
{
  "status": true,
  "message": "Berhasil memperbarui data",
  "data": {
    "id": 1,
    "name": "Kategori Update",
    "created_at": "2026-01-01T00:00:00.000000Z",
    "updated_at": "2026-01-01T00:00:00.000000Z"
  }
}

Response Error (404)
{
  "status": false,
  "message": "Data tidak ditemukan"
}

DELETE /category/{id}
Deskripsi

Menghapus kategori

Request

DELETE /api/category/1

Response Success (200)
{
  "status": true,
  "message": "Berhasil menghapus data",
  "data": {
    "id": 1,
    "name": "Kategori Update",
    "created_at": "2026-01-01T00:00:00.000000Z",
    "updated_at": "2026-01-01T00:00:00.000000Z"
  }
}

Response Error (404)
{
  "status": false,
  "message": "Data tidak ditemukan"
}