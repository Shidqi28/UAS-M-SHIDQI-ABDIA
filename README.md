# 📚 Aplikasi Perpustakaan

Aplikasi manajemen perpustakaan berbasis web menggunakan **Laravel Breeze** dengan fitur Login, Register, dan pengelolaan koleksi buku.

> **UAS Web Programming** — Semester Genap 2025/2026  
> Dosen: Nabila Azzahra, S.Kom | Kelas: TI25

---

## 🛠️ Teknologi

| Teknologi | Versi |
|-----------|-------|
| PHP | >= 8.1 |
| Laravel | 10.x |
| Laravel Breeze | 1.x |
| MySQL | 8.0+ |
| Bootstrap | 5.x |
| Vite | 4.x |

---

## ⚙️ Instalasi

```bash
# 1. Clone repositori
git clone https://github.com/username/aplikasi-perpustakaan.git
cd aplikasi-perpustakaan

# 2. Install dependensi PHP
composer install

# 3. Install dependensi frontend
npm install

# 4. Konfigurasi environment
cp .env.example .env
php artisan key:generate

# 5. Sesuaikan konfigurasi database di .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perpustakaan
DB_USERNAME=root
DB_PASSWORD=

# 6. Migrasi database & seeder
php artisan migrate --seed

# 7. Build asset frontend
npm run dev

# 8. Jalankan server
php artisan serve
```

Akses aplikasi di `http://localhost:8000`

---

## 🔐 Autentikasi (Laravel Breeze)

Aplikasi menggunakan **Laravel Breeze** untuk fitur autentikasi.

| Fitur | Route | Keterangan |
|-------|-------|------------|
| Login | `/login` | Masuk dengan email & password |
| Register | `/register` | Daftar akun baru |
| Logout | `/logout` | Keluar dari sesi |
| Dashboard | `/dashboard` | Halaman utama setelah login |

**Role pengguna:**
- `admin` — akses penuh ke seluruh fitur
- `petugas` — kelola transaksi dan buku
- `anggota` — lihat koleksi buku

---

## 📂 Struktur Menu

### 🗂️ Menu Master

#### 🏷️ Kategori
Mengelola jenis/kategori koleksi buku perpustakaan.

| Route | Method | Fungsi |
|-------|--------|--------|
| `/master/kategori` | GET | Daftar kategori |
| `/master/kategori/create` | GET | Form tambah kategori |
| `/master/kategori` | POST | Simpan kategori baru |
| `/master/kategori/{id}/edit` | GET | Form edit kategori |
| `/master/kategori/{id}` | PUT | Update kategori |
| `/master/kategori/{id}` | DELETE | Hapus kategori |

#### 📖 Buku
Mengelola seluruh koleksi buku perpustakaan.

| Route | Method | Fungsi |
|-------|--------|--------|
| `/master/buku` | GET | Daftar buku |
| `/master/buku/create` | GET | Form tambah buku |
| `/master/buku` | POST | Simpan buku baru |
| `/master/buku/{id}` | GET | Detail buku |
| `/master/buku/{id}/edit` | GET | Form edit buku |
| `/master/buku/{id}` | PUT | Update buku |
| `/master/buku/{id}` | DELETE | Hapus buku |

**Field Buku:**

| Field | Tipe | Keterangan |
|-------|------|------------|
| `id_buku` | VARCHAR | Kode unik buku |
| `judul` | VARCHAR | Judul buku |
| `jenis_koleksi` | VARCHAR | Jenis koleksi |
| `media` | VARCHAR | Media buku |
| `pengarang` | VARCHAR | Nama pengarang |
| `penerbit` | VARCHAR | Nama penerbit |
| `tahun` | YEAR | Tahun terbit |
| `cetakan` | INT | Cetakan ke- |
| `edisi` | VARCHAR | Edisi buku |
| `status` | ENUM | Status ketersediaan |
| `user_id` | FK | Relasi ke tabel users |

---

## 🗄️ Struktur Database (ERD)

```
users
├── id (PK)
├── name
├── email
├── password
└── role → 'admin', 'petugas', 'anggota'

detail_user
├── id (PK)
├── user_id (FK → users)
├── tempat_lahir
├── tgl_lahir
├── jenis_kelamin
├── alamat
├── jenis_anggota
├── status
└── jml_pinjam

books
├── id (PK)
├── id_buku
├── judul
├── jenis_koleksi
├── media
├── pengarang
├── penerbit
├── tahun
├── cetakan
├── edisi
├── status
└── user_id (FK → users)

transaksi
├── id (PK)
├── transaksi_code
├── id_anggota (FK → users)
├── id_petugas (FK → users)
├── tgl_pinjam
├── tgl_batas
├── id_kebijakan (FK → kebijakan)
└── status → 'dipinjam', 'selesai'

detail_transaksi
├── id (PK)
├── transaksi_code (FK → transaksi)
├── id_buku (FK → books)
├── tgl_kembali
├── total_denda
└── status_buku → 'dipinjam', 'kembali', 'rusak', 'hilang'

kebijakan
├── id (PK)
├── max_waktu_peminjaman
├── max_jml_buku
└── denda
```

---

## 📁 Struktur Direktori

```
app/
├── Http/
│   └── Controllers/
│       ├── Auth/               ← Laravel Breeze (login, register)
│       ├── Master/
│       │   ├── KategoriController.php
│       │   └── BukuController.php
│       └── DashboardController.php
├── Models/
│   ├── User.php
│   ├── DetailUser.php
│   ├── Book.php
│   ├── Transaksi.php
│   ├── DetailTransaksi.php
│   └── Kebijakan.php
database/
├── migrations/
└── seeders/
resources/
└── views/
    ├── auth/                   ← login, register
    ├── layouts/
    │   └── app.blade.php       ← layout utama dengan sidebar
    ├── dashboard.blade.php
    └── master/
        ├── kategori/
        │   ├── index.blade.php
        │   ├── create.blade.php
        │   └── edit.blade.php
        └── buku/
            ├── index.blade.php
            ├── create.blade.php
            ├── show.blade.php
            └── edit.blade.php
routes/
└── web.php
```

## 📸 Screenshot

![Register](screenshots/register.png)
![Login](screenshots/login.png)
![Dashboard](screenshots/dashboard.png)
![Book](screenshots/book.png)
![AddBook](screenshots/addbook.png)
![Kategori](screenshots/kategori.png)
![AddKategori](screenshots/addkategori.png)

---

## 🔗 Link Repository

> 📎 [https://github.com/username/aplikasi-perpustakaan](https://github.com/username/aplikasi-perpustakaan)

---

## 📄 Informasi UAS

| | |
|--|--|
| **Mata Kuliah** | Web Programming |
| **Dosen** | Nabila Azzahra, S.Kom |
| **Kelas / Ruang** | TI25 / LAB 1 |
| **Semester** | Genap 2025/2026 |
| **Sifat Soal** | Open Book / Utama |