# Sistem Nota Supply SPPG

Sistem manajemen nota barang supply untuk SPPG dengan 2 supplier (Gimbul Supplier dan Rudi Vegetables).

## 🎨 Fitur Utama

### 1. **Dashboard**
- Statistik total nota dan biaya
- Ringkasan per supplier (Gimbul & Rudi)
- Nota terbaru
- Retur belum dibayar
- Ringkasan harian

### 2. **Input Nota**
- Input nota dengan multiple barang dalam sekali input
- Auto-generate nomor nota
- Data barang dari database dengan harga fluktuatif
- Hitung otomatis total biaya
- Support untuk 2 supplier

### 3. **Laporan Per Supplier**
- Laporan terpisah untuk Gimbul Supplier
- Laporan terpisah untuk Rudi Vegetables
- Fitur edit dan delete nota
- View detail nota
- Cetak nota

### 4. **Cetak Nota**
- Format lengkap dengan logo
- Informasi SPPG tujuan (alamat, no telp)
- Tanggal pengiriman (hari dan tanggal)
- Diserahkan oleh (supplier + no rekening)
- Tabel detail barang
- Total biaya dan terbilang
- Catatan
- Tanda tangan (diterima & diserahkan)

### 5. **Retur Barang**
- Input retur dengan harga berbeda dari supply
- Status pembayaran (Sudah/Belum Dibayar)
- Edit retur
- Update status pembayaran
- Delete retur

### 6. **Detail Harian**
- Filter per tanggal
- Statistik nota per hari
- Detail per supplier
- Daftar nota dan retur per hari
- Total biaya dan nett

### 7. **Data Barang**
- Master data barang
- Harga default (bisa diubah saat input nota)
- CRUD barang

## 🚀 Instalasi

### Persyaratan
- PHP 7.4 atau lebih tinggi
- MySQL 5.7 atau lebih tinggi
- Web Server (Apache/Nginx)
- Browser modern

### Langkah-langkah Instalasi

#### 1. **Setup Database**
```sql
-- Buat database
CREATE DATABASE nota_supply_sppg;

-- Import file database.sql
mysql -u root -p nota_supply_sppg < database.sql
```

Atau import manual melalui phpMyAdmin:
1. Buka phpMyAdmin
2. Buat database baru: `nota_supply_sppg`
3. Import file `database.sql`

#### 2. **Konfigurasi Database**
Edit file `config/database.php` sesuai dengan konfigurasi MySQL Anda:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');          // Sesuaikan username
define('DB_PASS', '');              // Sesuaikan password
define('DB_NAME', 'nota_supply_sppg');
```

#### 3. **Setup Web Server**

**Untuk XAMPP/WAMP:**
1. Copy folder project ke `htdocs/` atau `www/`
2. Rename folder menjadi `nota_supply_sppg`
3. Akses via browser: `http://localhost/nota_supply_sppg/`

**Untuk PHP Built-in Server:**
```bash
cd /path/to/project
php -S localhost:8000
```
Akses via browser: `http://localhost:8000/`

#### 4. **Update Base URL (Opsional)**
Edit file `config/database.php` bagian BASE_URL:
```php
define('BASE_URL', 'http://localhost/nota_supply_sppg/');
```

## 📁 Struktur Folder

```
nota_supply_sppg/
├── config/
│   └── database.php          # Konfigurasi database & fungsi helper
├── includes/
│   ├── header.php           # Header & CSS
│   ├── sidebar.php          # Sidebar navigasi
│   └── footer.php           # Footer & JavaScript
├── index.php                # Dashboard
├── input_nota.php           # Form input nota
├── edit_nota.php            # Form edit nota
├── detail_nota.php          # Detail nota
├── cetak_nota.php           # Cetak nota
├── laporan_gimbul.php       # Laporan Gimbul Supplier
├── laporan_rudi.php         # Laporan Rudi Vegetables
├── retur.php                # Manajemen retur
├── edit_retur.php           # Edit retur
├── data_barang.php          # Master data barang
├── detail_harian.php        # Detail & statistik harian
├── database.sql             # File SQL database
└── README.md                # Dokumentasi
```

## 📊 Database Schema

### Tabel: `suppliers`
- id (PK)
- nama
- no_rekening
- alamat
- no_telp

### Tabel: `barang`
- id (PK)
- nama_barang
- satuan
- harga_default

### Tabel: `nota`
- id (PK)
- no_nota (UNIQUE)
- supplier_id (FK)
- tanggal_pengiriman
- sppg_tujuan
- alamat_tujuan
- no_telp_tujuan
- total_biaya
- catatan

### Tabel: `nota_detail`
- id (PK)
- nota_id (FK)
- barang_id (FK)
- nama_barang
- jumlah
- satuan
- harga_satuan
- harga_total

### Tabel: `retur`
- id (PK)
- tanggal
- supplier_id (FK)
- nama_barang
- berat
- harga
- total
- status_bayar
- keterangan

## 🎯 Cara Penggunaan

### 1. Input Nota Baru
1. Klik menu **"Input Nota"**
2. Pilih supplier (Gimbul/Rudi)
3. Isi tanggal pengiriman
4. Isi SPPG tujuan, alamat, dan no telp
5. Pilih barang dari dropdown
6. Isi jumlah (harga otomatis terisi, bisa diubah)
7. Klik **"Tambah Barang"** untuk menambah item
8. Isi catatan (opsional)
9. Klik **"Simpan Nota"**
10. Klik **"Cetak Nota"** untuk mencetak

### 2. Edit Nota
1. Buka **"Laporan Gimbul"** atau **"Laporan Rudi"**
2. Klik tombol **Edit** (icon pensil)
3. Ubah data yang diperlukan
4. Klik **"Update Nota"**

### 3. Cetak Nota
1. Dari laporan atau dashboard, klik tombol **Cetak** (icon printer)
2. Halaman cetak akan terbuka di tab baru
3. Klik tombol **"Cetak Nota"** atau Ctrl+P
4. Pilih printer atau Save as PDF

### 4. Input Retur
1. Klik menu **"Retur Barang"**
2. Isi form di sebelah kiri:
   - Tanggal
   - Supplier
   - Nama barang
   - Berat (Kg)
   - Harga per Kg
   - Status pembayaran
   - Keterangan
3. Klik **"Simpan Retur"**

### 5. Update Status Pembayaran Retur
1. Di halaman Retur, klik tombol **✓** (hijau) untuk tandai sudah dibayar
2. Atau klik tombol **✗** (abu-abu) untuk tandai belum dibayar

### 6. Lihat Detail Harian
1. Klik menu **"Detail Harian"**
2. Pilih tanggal yang ingin dilihat
3. Klik **"Filter"**
4. Lihat statistik dan detail nota per hari

### 7. Kelola Data Barang
1. Klik menu **"Data Barang"**
2. Untuk tambah: isi form dan klik **"Simpan Barang"**
3. Untuk edit: klik tombol **Edit**, ubah data, klik **"Update Barang"**
4. Untuk hapus: klik tombol **Hapus**

## 🎨 Tema & Desain

- **Warna Utama**: Orange (#ff8c00) dan Hijau (#28a745)
- **Framework**: Bootstrap 5.3
- **Icons**: Font Awesome 6.4
- **Responsive**: Ya, support mobile dan tablet
- **Print-friendly**: Halaman cetak dioptimalkan untuk printer

## 📝 Catatan Penting

1. **Nomor Nota**: Auto-generate dengan format `YYYYMMDDXXXX` (contoh: 202411050001)
2. **Harga Fluktuatif**: Harga default dari database bisa diubah saat input nota tanpa mengubah harga di database
3. **Harga Retur**: Harga retur berbeda dengan harga supply, diinput manual
4. **Delete Nota**: Akan menghapus semua detail barang terkait (cascade delete)
5. **Backup Database**: Lakukan backup database secara berkala

## 🔧 Troubleshooting

### Error: Connection failed
- Pastikan MySQL service berjalan
- Cek konfigurasi di `config/database.php`
- Pastikan database sudah dibuat

### Halaman blank/error 500
- Cek error log PHP
- Pastikan semua file ada dan tidak corrupt
- Cek permission folder (755 untuk folder, 644 untuk file)

### Cetak tidak muncul
- Pastikan browser mengizinkan popup
- Cek printer/PDF driver
- Gunakan browser modern (Chrome, Firefox, Edge)

## 📞 Support

Jika ada pertanyaan atau masalah, silakan hubungi developer atau buat issue di repository.

## 📄 License

Copyright © 2024 - Sistem Nota Supply SPPG

---

**Dibuat dengan ❤️ menggunakan PHP, MySQL, Bootstrap & Font Awesome**
