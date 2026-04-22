# 📦 Inventaris Barang

Aplikasi ini adalah sistem manajemen inventori berbasis web yang dibangun menggunakan **Laravel** dan **MySQL (XAMPP)**.

---

## 🚀 Fitur Utama

* Manajemen data barang
* Stok masuk & keluar
* Kategori barang
* Laporan sederhana

---

## 🛠️ Persyaratan Sistem

Pastikan sudah menginstall:

* PHP >= 8.2
* Composer
* XAMPP / MySQL
* Node.js & NPM

---

## ⚙️ Cara Menjalankan Project

### 1. Clone Repository

```bash
git clone https://github.com/username/Inventori-Barang.git
cd Inventori-Barang
```

---

### 2. Install Dependency

```bash
composer install
npm install
```

---

### 3. Copy File Environment

```bash
cp .env.example .env
```

---

### 4. Generate Key

```bash
php artisan key:generate
```

---

### 5. Setup Database

1. Jalankan XAMPP → aktifkan **Apache & MySQL**
2. Buka phpMyAdmin (`http://localhost/phpmyadmin`)
3. Buat database baru dengan nama:

   ```
   inventori_barang
   ```
4. Import file:

   ```
   database/sql/inventori_barang.sql
   ```

---

### 6. Konfigurasi Database (.env)

Sesuaikan file `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=inventori_barang
DB_USERNAME=root
DB_PASSWORD=
```

---

### 7. Jalankan Server

```bash
php artisan serve
```

Akses aplikasi di:

```
http://127.0.0.1:8000
```

---

### 8. Jalankan Frontend (Jika menggunakan Vite)

```bash
npm run dev
```

---

## 🔐 Catatan

* File `.env` tidak disertakan dalam repository
* Gunakan data dummy untuk keamanan
* Folder seperti `vendor/` dan `node_modules/` tidak di-upload

---

## 📁 Struktur Penting

* `app/` → Logic aplikasi
* `routes/` → Routing
* `resources/views/` → Tampilan
* `database/sql/` → File database (.sql)

---

## 👨‍💻 Author

Dibuat untuk keperluan portofolio.
