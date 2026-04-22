<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# DOKUMENTASI API PERPUSTAKAAN

Dokumentasi ini menjelaskan tentang spesifikasi API pada layanan manajemen buku.

## Base URL

`http://localhost:8000/api/`

## Endpoints

### GET /books

Endpoint ini untuk mendapatkan daftar seluruh buku.

#### Response

- **Status:** 200 (OK)
- **Body**

```json
{
    "status": true,
    "message": "Berhasil mengambil semua data buku",
    "data": [
        {
            "id": 1,
            "title": "Laskar Pelangi",
            "author": "Andrea Hirata",
            "year": 2005,
            "stock": 15
        }
    ]
}
```

### GET /books/{id}

Endpoint ini untuk mendapatkan detail dari satu buku.

#### Parameter (PATH)

- **id:** integer (id buku)

#### Response

- **Status:** 200 (OK)
- **Body**

```json
{
    "status": true,
    "message": "Data ditemukan",
    "data": {
        "id": 1,
        "title": "Laskar Pelangi",
        "author": "Andrea Hirata",
        "year": 2005,
        "stock": 15
    }
}
```

- **Status:** 404 (Data Not Found)
- **Body**

```json
{
    "status": false,
    "message": "Data tidak ditemukan",
    "data": null
}
```

---

### POST /books

Endpoint ini untuk menambah buku baru ke dalam koleksi.

#### Request Body

```json
{
    "title": "Bumi Manusia",
    "author": "Pramoedya Ananta Toer",
    "year": 1980,
    "stock": 10
}
```

#### Response

- **Status:** 201 (Created)
- **Body**

```json
{
    "status": true,
    "message": "Buku berhasil ditambahkan",
    "data": {
        "id": 2,
        "title": "Bumi Manusia",
        "author": "Pramoedya Ananta Toer",
        "year": 1980,
        "stock": 10
    }
}
```

---

### PUT /books/{id}

Endpoint ini untuk memperbarui data buku terpilih.

#### Parameter (PATH)

- **id:** integer (id buku)

#### Request Body

```json
{
    "title": "Bumi Manusia Revised",
    "author": "Pramoedya Ananta Toer",
    "year": 1981,
    "stock": 5
}
```

#### Response

- **Status:** 200 (OK)
- **Body**

```json
{
    "status": true,
    "message": "Buku berhasil diperbarui",
    "data": {
        "id": 2,
        "title": "Bumi Manusia Revised",
        "author": "Pramoedya Ananta Toer",
        "year": 1981,
        "stock": 5
    }
}
```

- **Status:** 404 (Data Not Found)
- **Body**

```json
{
    "status": false,
    "message": "Data tidak ditemukan",
    "data": null
}
```

---

### DELETE /books/{id}

Endpoint ini untuk menghapus buku terpilih dari database.

#### Parameter (PATH)

- **id:** integer (id buku)

#### Response

- **Status:** 200 (OK)
- **Body**

```json
{
    "status": true,
    "message": "Buku berhasil dihapus",
    "data": null
}
```

- **Status:** 404 (Data Not Found)
- **Body**

```json
{
    "status": false,
    "message": "Data tidak ditemukan",
    "data": null
}
```
```