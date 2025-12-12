# Bismillah
# 🏷️ BidHouse – Online Auction Backend API

BidHouse adalah backend REST API untuk platform lelang online.
Project ini dibuat sebagai **Backend Engineer Technical Test**, dengan fokus pada:
- Autentikasi berbasis token
- Role-based access (Admin & User)
- Proses lelang (item, bidding, penentuan pemenang)
- Desain API yang jelas dan mudah diuji

---

## 🚀 Tech Stack
- PHP 8.2
- Laravel 12
- Laravel Sanctum (Token Authentication)
- MySQL
- Postman (API Testing)

---

## 📂 Fitur Utama

### 🔐 Autentikasi
- Register user
- Login & logout berbasis token
- Endpoint `/me` untuk info user login

### 👤 Role
- **Admin**
  - Create item lelang
  - Update item
  - Delete item
  - Menutup lelang & menentukan pemenang
- **User**
  - Melihat item lelang
  - Melakukan bid selama lelang aktif

### 🏷️ Lelang & Bid
- Item memiliki waktu mulai & berakhir
- Bid hanya bisa dilakukan jika lelang aktif
- Bid harus lebih tinggi dari harga saat ini
- Pemenang ditentukan berdasarkan bid tertinggi

**Catatan:**  
Status `open` tidak selalu berarti lelang sudah aktif.  
Item hanya dapat menerima bid jika waktu sekarang berada di antara `start_time` dan `end_time`.

---

## ⚙️ Cara Menjalankan Project

### 1. Clone repository
Jalankan perintah berikut di terminal:

```bash
git clone <repository-url>
cd bidhouse
```
### 2️. Install dependency (TERMINAL)    

Install dependency menggunakan Composer:

```bash
composer install
```

### 3️. Setup environment (TERMINAL)

```bash
cp .env.example .env
php artisan key:generate
```

### 4️. Konfigurasi database (FILE .env)
Cari bagian ini:
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=

Ubah jadi:
DB_DATABASE=bidhouse
DB_USERNAME=root
DB_PASSWORD=

### 5️. Jalankan migration (TERMINAL)

```bash
php artisan migrate
```


### 6️. Jalankan server (TERMINAL)
```bash
php artisan serve
```