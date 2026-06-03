# Sistem Inventaris Peminjaman Barang - TEFA

Aplikasi web untuk mengelola sistem peminjaman barang dengan fitur inventaris yang lengkap, dibangun dengan Laravel 12.

## 📋 Fitur Utama

### 1. **Manajemen Barang (CRUD)**
- ✅ Tambah barang baru
- ✅ Lihat daftar barang dengan pagination
- ✅ Edit data barang
- ✅ Hapus barang
- ✅ Upload foto barang
- ✅ Pencarian barang berdasarkan nama atau kategori
- ✅ Filter barang berdasarkan kategori
- ✅ Filter barang dengan stok menipis (≤5 unit)
- ✅ Export data barang ke PDF
- ✅ Export data barang ke Excel

### 2. **Manajemen Peminjaman (CRUD)**
- ✅ Tambah peminjaman barang baru
- ✅ Lihat daftar peminjaman dengan pagination
- ✅ Edit status peminjaman
- ✅ Hapus data peminjaman
- ✅ Pencarian peminjaman berdasarkan nama peminjam atau barang
- ✅ Filter peminjaman berdasarkan status
- ✅ Export data peminjaman ke PDF
- ✅ Export data peminjaman ke Excel

### 3. **Sistem Stok Otomatis**
- ✅ Stok barang berkurang otomatis saat peminjaman dibuat
- ✅ Stok barang bertambah otomatis saat status peminjaman diubah menjadi "Dikembalikan"
- ✅ Validasi stok - pencegahan peminjaman melebihi stok tersedia
- ✅ Notifikasi visual untuk barang dengan stok menipis (≤5 unit)

### 4. **Dashboard Statistik**
- ✅ Total jumlah barang
- ✅ Total jumlah peminjam
- ✅ Total peminjaman
- ✅ Total stok barang
- ✅ Peminjaman aktif (status: dipinjam)
- ✅ Barang dengan stok menipis
- ✅ Peminjaman terlambat
- ✅ Chart stok per kategori
- ✅ Chart status peminjaman

### 5. **Data Peminjam (Seeder)**
Sistem menyediakan data peminjam awal yang dapat digunakan langsung:
- Ahmad Fauzan (Kelas XI - PPLG 1)
- Rizky Pratama (Kelas XI - PPLG 2)
- Dinda Putri (Kelas XI - PPLG 1)

### 6. **Data Barang Awal (Seeder)**
Sistem menyediakan data barang awal yang dapat digunakan langsung:
- Laptop Asus (Laptop) - Stok: 10
- Mouse Logtech (Aksesoris) - Stok: 15
- Keyboard Mechanical (Aksesoris) - Stok: 8

## 🗄️ Struktur Database

### Tabel: `peminjams`
| Field | Type | Deskripsi |
|-------|------|-----------|
| id | INT | Primary Key |
| nama_peminjam | VARCHAR | Nama peminjam |
| kelas | VARCHAR | Kelas peminjam |
| jurusan | VARCHAR | Jurusan peminjam |
| no_hp | VARCHAR | Nomor HP peminjam |
| created_at | TIMESTAMP | Waktu dibuat |
| updated_at | TIMESTAMP | Waktu diupdate |

### Tabel: `barangs`
| Field | Type | Deskripsi |
|-------|------|-----------|
| id | INT | Primary Key |
| nama_barang | VARCHAR | Nama barang |
| kategori_barang | VARCHAR | Kategori barang |
| stok | INT | Jumlah stok |
| kondisi_barang | VARCHAR | Kondisi barang (Baik/Rusak Ringan/Rusak Berat) |
| foto_barang | VARCHAR | Path foto barang |
| created_at | TIMESTAMP | Waktu dibuat |
| updated_at | TIMESTAMP | Waktu diupdate |

### Tabel: `peminjamans`
| Field | Type | Deskripsi |
|-------|------|-----------|
| id | INT | Primary Key |
| peminjam_id | INT | Foreign Key ke tabel peminjams |
| barang_id | INT | Foreign Key ke tabel barangs |
| tanggal_pinjam | DATE | Tanggal peminjaman |
| tanggal_kembali | DATE | Tanggal pengembalian |
| jumlah_pinjam | INT | Jumlah barang yang dipinjam |
| status_peminjaman | ENUM | Status (dipinjam/dikembalikan/terlambat) |
| created_at | TIMESTAMP | Waktu dibuat |
| updated_at | TIMESTAMP | Waktu diupdate |

## 🔄 Relasi Database

```
peminjams (1) ─── (Many) peminjamans ─── (Many) barangs
```

- **Satu peminjam dapat melakukan banyak peminjaman**
- **Satu barang dapat dipinjam berkali-kali**
- **Setiap peminjaman harus terhubung dengan data peminjam dan barang**

## 🚀 Instalasi & Setup

### Prerequisites
- PHP 8.2 atau lebih tinggi
- Composer
- MySQL 8.0 atau lebih tinggi
- Node.js (opsional, untuk asset compilation)

### Langkah Instalasi

1. **Clone atau ekstrak project**
   ```bash
   cd c:\Users\lenov\AssesmenPkl
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Setup .env file**
   ```bash
   cp .env.example .env
   # Edit .env file dengan konfigurasi database Anda
   # Pastikan database name: inventaris_tefa
   # DB_CONNECTION=mysql
   # DB_DATABASE=inventaris_tefa
   ```

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Buat migrations (automatic saat serve)**
   ```bash
   php artisan migrate
   ```

6. **Jalankan seeders untuk data awal**
   ```bash
   php artisan db:seed
   ```

7. **Buat storage symbolic link**
   ```bash
   php artisan storage:link
   ```

8. **Jalankan development server**
   ```bash
   php artisan serve
   ```

   Akses aplikasi di: `http://127.0.0.1:8000`

## 📖 Panduan Penggunaan

### Dashboard
- Tampilkan statistik lengkap sistem
- Monitor barang dengan stok menipis
- Lihat peminjaman aktif dan terlambat
- Analisis dengan chart stok per kategori dan status peminjaman

### Manajemen Barang
1. **Tambah Barang**
   - Klik tombol "Tambah Barang"
   - Isi form dengan data barang
   - Upload foto (opsional)
   - Klik "Simpan Barang"

2. **Edit Barang**
   - Klik tombol "Edit" pada barang yang ingin diubah
   - Ubah data sesuai kebutuhan
   - Klik "Perbarui Barang"

3. **Hapus Barang**
   - Klik tombol "Hapus" pada barang yang ingin dihapus
   - Konfirmasi penghapusan

4. **Pencarian & Filter**
   - Gunakan search box untuk mencari berdasarkan nama atau kategori
   - Gunakan dropdown kategori untuk filter kategori spesifik
   - Centang "Stok Menipis" untuk melihat hanya barang dengan stok ≤5

5. **Export**
   - Klik "Export PDF" untuk export ke format PDF
   - Klik "Export Excel" untuk export ke format Excel

### Manajemen Peminjaman
1. **Tambah Peminjaman**
   - Klik tombol "Tambah Peminjaman"
   - Pilih peminjam dari dropdown
   - Pilih barang yang ingin dipinjam
   - Atur jumlah pinjam (sistem akan memvalidasi stok)
   - Tentukan tanggal pinjam
   - Klik "Simpan Peminjaman"
   - **Stok barang akan berkurang otomatis**

2. **Edit Peminjaman**
   - Klik tombol "Edit" pada peminjaman yang ingin diubah
   - Ubah status peminjaman:
     - **Dipinjam**: Status peminjaman aktif
     - **Dikembalikan**: Barang sudah dikembalikan (stok akan bertambah)
     - **Terlambat**: Peminjaman terlambat
   - Klik "Perbarui Peminjaman"
   - **Jika diubah ke "Dikembalikan", stok barang akan bertambah otomatis**

3. **Hapus Peminjaman**
   - Klik tombol "Hapus" pada peminjaman yang ingin dihapus
   - Konfirmasi penghapusan
   - **Jika peminjaman belum dikembalikan, stok akan dikembalikan**

4. **Pencarian & Filter**
   - Gunakan search box untuk mencari berdasarkan nama peminjam atau barang
   - Gunakan dropdown status untuk filter status peminjaman

5. **Export**
   - Klik "Export PDF" untuk export semua peminjaman ke PDF
   - Klik "Export Excel" untuk export semua peminjaman ke Excel

## 🔔 Sistem Notifikasi

Sistem menampilkan notifikasi otomatis untuk:
- ✅ **Stok Menipis**: Barang dengan stok ≤ 5 unit ditampilkan di bagian atas setiap halaman
- ✅ **Peminjaman Berhasil**: Notifikasi hijau saat peminjaman berhasil ditambahkan
- ✅ **Error Validation**: Notifikasi merah saat ada error input
- ✅ **Stok Tidak Cukup**: Alert saat mencoba meminjam lebih dari stok yang tersedia

## 📂 Struktur Folder Project

```
AssesmenPkl/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── BarangController.php      # Controller CRUD Barang
│   │       ├── PeminjamanController.php  # Controller CRUD Peminjaman
│   │       └── DashboardController.php   # Controller Dashboard
│   ├── Models/
│   │   ├── Barang.php                    # Model Barang
│   │   ├── Peminjam.php                  # Model Peminjam
│   │   └── Peminjaman.php                # Model Peminjaman
│   └── Exports/
│       ├── BarangExport.php              # Export Barang ke Excel
│       └── PeminjamanExport.php          # Export Peminjaman ke Excel
├── database/
│   ├── migrations/
│   │   ├── create_peminjams_table.php
│   │   ├── create_barangs_table.php
│   │   └── create_peminjamans_table.php
│   └── seeders/
│       ├── PeminjamSeeder.php            # Seeder data peminjam
│       └── BarangSeeder.php              # Seeder data barang
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php             # Layout utama
│       ├── barang/
│       │   ├── index.blade.php           # List barang
│       │   ├── create.blade.php          # Form tambah barang
│       │   ├── edit.blade.php            # Form edit barang
│       │   └── export-pdf.blade.php      # Template PDF barang
│       ├── peminjaman/
│       │   ├── index.blade.php           # List peminjaman
│       │   ├── create.blade.php          # Form tambah peminjaman
│       │   ├── edit.blade.php            # Form edit peminjaman
│       │   └── export-pdf.blade.php      # Template PDF peminjaman
│       └── dashboard.blade.php           # Dashboard statistik
├── routes/
│   └── web.php                           # Route web application
└── composer.json                         # Dependencies

```

## 🔧 Teknologi yang Digunakan

- **Framework**: Laravel 12
- **Database**: MySQL
- **Frontend**: Bootstrap 5, Chart.js
- **Export PDF**: barryvdh/laravel-dompdf
- **Export Excel**: maatwebsite/excel
- **PHP Version**: 8.2+

## 📊 Fitur Lanjutan

### Validasi Input
- ✅ Validasi required fields
- ✅ Validasi format file gambar (JPG, PNG, GIF)
- ✅ Validasi ukuran file (max 2MB)
- ✅ Validasi tanggal kembali >= tanggal pinjam
- ✅ Validasi jumlah pinjam <= stok tersedia

### Keamanan
- ✅ CSRF Protection
- ✅ Input Sanitization
- ✅ SQL Injection Prevention (menggunakan Eloquent ORM)
- ✅ File Upload Security

### Performance
- ✅ Pagination untuk daftar barang dan peminjaman
- ✅ Database indexing
- ✅ Query optimization dengan eager loading
- ✅ Asset caching

## 🎨 UI/UX Features

- ✅ Responsive Design (Mobile-friendly)
- ✅ Dark mode compatible
- ✅ Intuitive Navigation
- ✅ Progress indicators
- ✅ Confirmation dialogs
- ✅ Color-coded status badges
- ✅ Interactive charts
- ✅ Toast notifications

## 📝 Contoh Use Case

### Skenario 1: Peminjaman Barang
1. Ahmad Fauzan ingin meminjam 2 Laptop Asus
2. Admin membuka aplikasi > Peminjaman > Tambah Peminjaman
3. Pilih "Ahmad Fauzan" sebagai peminjam
4. Pilih "Laptop Asus" sebagai barang
5. Atur jumlah pinjam: 2
6. Sistem otomatis megurangi stok Laptop Asus dari 10 menjadi 8
7. Peminjaman tercatat dengan status "Dipinjam"

### Skenario 2: Pengembalian Barang
1. Ahmad Fauzan mengembalikan 2 Laptop Asus
2. Admin membuka aplikasi > Peminjaman
3. Klik "Edit" pada peminjaman Ahmad Fauzan
4. Ubah status dari "Dipinjam" menjadi "Dikembalikan"
5. Sistem otomatis menambah stok Laptop Asus dari 8 kembali menjadi 10
6. Peminjaman tercatat dengan status "Dikembalikan"

## 🐛 Troubleshooting

**Database tidak terhubung**
- Pastikan MySQL running
- Cek konfigurasi di .env file
- Jalankan `php artisan migrate`

**Foto barang tidak tampil**
- Pastikan sudah menjalankan `php artisan storage:link`
- Cek folder `storage/app/public/barang`

**Export PDF error**
- Pastikan folder `storage/logs` writable
- Update dompdf: `composer update barryvdh/laravel-dompdf`

**Export Excel error**
- Pastikan folder writable
- Update maatwebsite/excel: `composer update maatwebsite/excel`

## 📞 Support

Untuk bantuan lebih lanjut, hubungi administrator sistem.

---

**Versi**: 1.0
**Last Updated**: 3 Juni 2026
**Developer**: Sistem Inventaris TEFA
