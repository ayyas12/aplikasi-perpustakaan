# Sistem Perpustakaan

Aplikasi web sederhana untuk mengelola perpustakaan dengan fitur CRUD lengkap dan relasi antar tabel.

## Fitur

### 1. Manajemen Buku
- ✅ Tambah, Edit, Hapus Buku
- ✅ Relasi dengan Kategori dan Penerbit
- ✅ Tracking jumlah dan stok tersedia

### 2. Manajemen Anggota
- ✅ Tambah, Edit, Hapus Anggota
- ✅ Data lengkap: nama, alamat, email, no HP

### 3. Manajemen Kategori & Penerbit
- ✅ CRUD Kategori Buku
- ✅ CRUD Penerbit
- ✅ Relasi dengan Buku

### 4. Transaksi Peminjaman
- ✅ Peminjaman buku
- ✅ Pengembalian buku
- ✅ Tracking status peminjaman
- ✅ Detail peminjaman dengan relasi

### 5. Multi Role
- ✅ Admin: Full access
- ✅ Petugas: Kelola buku, anggota, transaksi
- ✅ Mahasiswa: Lihat buku, pinjam, lihat peminjaman sendiri

## Struktur Database

### Tabel Utama:
1. **tbl_user** - User login (admin, petugas, mahasiswa)
2. **tbl_anggota** - Data anggota perpustakaan
3. **tbl_buku** - Data buku
4. **tbl_kategori** - Kategori buku
5. **tbl_penerbit** - Penerbit buku
6. **tbl_peminjaman** - Header peminjaman
7. **tbl_peminjaman_detail** - Detail buku yang dipinjam

### Relasi:
- `tbl_buku` → `tbl_kategori` (id_kategori)
- `tbl_buku` → `tbl_penerbit` (id_penerbit)
- `tbl_peminjaman` → `tbl_anggota` (id_anggota)
- `tbl_peminjaman` → `tbl_user` (id_user)
- `tbl_peminjaman_detail` → `tbl_peminjaman` (id_peminjaman)
- `tbl_peminjaman_detail` → `tbl_buku` (id_buku)
- `tbl_user` → `tbl_anggota` (id_anggota) - untuk mahasiswa

## Instalasi

1. **Import Database**
   - Buka phpMyAdmin
   - Import file `db_perpustakaan.sql`

2. **Konfigurasi Database**
   - Edit `config/db.php` jika perlu
   - Default: localhost, root, password kosong

3. **Reset Password (Optional)**
   - Buka `reset_password.php` di browser
   - Password default: `admin123`

4. **Update Database (Jika sudah ada)**
   - Buka `update_database.php` untuk menambahkan role mahasiswa

## Login

### Default User:
- **Admin**: username: `admin`, password: `admin123`
- **Petugas**: username: `petugas`, password: `admin123`
- **Mahasiswa**: username: `mahasiswa`, password: `admin123`

## Teknologi

- **Backend**: PHP (Native)
- **Frontend**: Bootstrap 5.3.3
- **Database**: MySQL/MariaDB
- **Server**: XAMPP (Apache + MySQL)

## Struktur Folder

```
app_perpustakaan/
├── anggota/          # CRUD Anggota
├── buku/             # CRUD Buku
├── kategori/          # CRUD Kategori
├── penerbit/          # CRUD Penerbit
├── transaksi/         # Peminjaman & Pengembalian
├── config/            # Konfigurasi (DB, Session)
├── includes/          # Header, Footer, Auth
├── asset/             # CSS & JS Custom
└── index.php          # Dashboard
```

## Fitur CRUD

Semua modul memiliki fitur CRUD lengkap:
- **Create**: Form tambah data
- **Read**: Tabel list data
- **Update**: Form edit data
- **Delete**: Hapus data dengan konfirmasi

## Catatan

- Semua form menggunakan validasi
- Password di-hash dengan `password_hash()`
- Menggunakan prepared statement untuk keamanan
- Responsive design dengan Bootstrap
- Alert success/error untuk feedback user

## Screenshot Fitur

### Dashboard
- Statistik untuk Admin/Petugas
- Menu berbeda per role
- Card-based layout

### List Data
- Tabel responsive
- Pagination ready
- Action buttons (Edit, Hapus)

### Form
- Validasi HTML5
- Bootstrap form styling
- Auto-focus pada field pertama

---

**Dibuat untuk Uji Kompetensi Pemrograman Web**





"# aplikasi-perpustakaan" 
