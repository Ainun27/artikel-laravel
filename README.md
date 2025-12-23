# 📘 Dokumentasi Routing Backend – Laravel Artikel App


## ⚙️ Instalasi & Setup

## 1. Clone repository & install dependency

git clone <url-repo-ini> nama-folder

cd nama-folder

```
composer install 
npm install
```
setting env 

atur bagian database

jalanin 
```
php migrate --seed
```


jalanin 2 cmd
```
npm run dev
php artisan serve
```

## 🔐 Authentication Routes

| Method | URI               | Controller             | Keterangan             |
|--------|-------------------|------------------------|------------------------|
| GET    | /auth/login       | AuthController@showLoginForm | Menampilkan form login |
| POST   | /auth/login       | AuthController@login   | Memproses login        |
| GET    | /auth/register    | AuthController@showRegisterForm | Menampilkan form registrasi |
| POST   | /auth/register    | AuthController@register | Memproses registrasi   |
| POST   | /auth/logout      | AuthController@logout  | Logout user            |

---

## 🏠 Public Route

| Method | URI     | Keterangan        |
|--------|---------|-------------------|
| GET    | /       | Halaman Home (umum) |

---

## 🔒 Protected Routes (Hanya untuk user yang sudah login)

Semua rute di bawah ini menggunakan middleware `auth`.

### 📊 Dashboard

| Method | URI         | Controller       | Keterangan        |
|--------|-------------|------------------|-------------------|
| GET    | /dashboard  | - (Closure)      | Halaman dashboard |

---

### 📰 Artikel (Resource)

| Method | URI                 | Controller               | Keterangan                  |
|--------|---------------------|--------------------------|-----------------------------|
| GET    | /artikels           | ArtikelController@index  | Daftar artikel              |
| GET    | /artikels/create    | ArtikelController@create | Form tambah artikel         |
| POST   | /artikels           | ArtikelController@store  | Simpan artikel              |
| GET    | /artikels/{id}      | ArtikelController@show   | Lihat detail artikel        |
| GET    | /artikels/{id}/edit | ArtikelController@edit   | Edit artikel                |
| PUT    | /artikels/{id}      | ArtikelController@update | Update artikel              |
| DELETE | /artikels/{id}      | ArtikelController@destroy| Hapus artikel               |

---

### 🗂️ Kategori (Resource)

| Method | URI                    | Controller                | Keterangan                  |
|--------|------------------------|---------------------------|-----------------------------|
| GET    | /kategoris             | KategoriController@index  | Daftar kategori             |
| GET    | /kategoris/create      | KategoriController@create | Form tambah kategori        |
| POST   | /kategoris             | KategoriController@store  | Simpan kategori             |
| GET    | /kategoris/{id}        | KategoriController@show   | Lihat detail kategori       |
| GET    | /kategoris/{id}/edit   | KategoriController@edit   | Edit kategori               |
| PUT    | /kategoris/{id}        | KategoriController@update | Update kategori             |
| DELETE | /kategoris/{id}        | KategoriController@destroy| Hapus kategori              |

---

### 👤 Users (Resource)

| Method | URI                 | Controller             | Keterangan                  |
|--------|---------------------|------------------------|-----------------------------|
| GET    | /users              | UserController@index   | Daftar user                 |
| GET    | /users/create       | UserController@create  | Form tambah user            |
| POST   | /users              | UserController@store   | Simpan user                 |
| GET    | /users/{id}         | UserController@show    | Lihat detail user           |
| GET    | /users/{id}/edit    | UserController@edit    | Edit user                   |
| PUT    | /users/{id}         | UserController@update  | Update user                 |
| DELETE | /users/{id}         | UserController@destroy | Hapus user                  |

---

## 📎 Catatan Tambahan

