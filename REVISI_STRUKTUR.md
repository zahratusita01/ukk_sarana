# Ringkasan Revisi Struktur Database dan Backend

## Perubahan Database

### 1. Users Table (Admin)
**Sebelum:**
- id (auto increment)
- name
- email (unique)
- email_verified_at
- password
- remember_token
- timestamps

**Sesudah:**
- id (primary key)
- username (unique)
- password
- role (default: 'admin')
- timestamps

### 2. Siswas Table
**Sebelum:**
- id (auto increment)
- nama
- nis (unique string)
- user_id (foreign key)
- kelas
- jurusan
- timestamps

**Sesudah:**
- nis (integer, primary key)
- nama
- kelas (varchar(10))
- timestamps

### 3. Kategoris Table
**Sebelum:**
- id (auto increment)
- nama (unique)
- timestamps

**Sesudah:**
- id_kategori (integer, primary key)
- ket_kategori (varchar(30))
- timestamps

### 4. Aspirasis Table
**Sebelum:**
- id_aspirasi (auto increment)
- id_kategori (foreign key)
- status (enum: pending, diproses, selesai)
- feedback (text, nullable)
- timestamps

**Sesudah:**
- id_aspirasi (integer, primary key)
- id_kategori (integer, foreign key ke kategoris.id_kategori)
- status (enum: Menunggu, Proses, Selesai)
- feedback (integer, nullable)
- timestamps

### 5. Input_aspirasis Table
**Sebelum:**
- id_pelaporan (auto increment)
- nis (string, foreign key)
- id_kategori (foreign key)
- lokasi (string)
- keterangan (text)
- status (enum: pending, diproses, selesai)
- feedback (text, nullable)
- timestamps

**Sesudah:**
- id_pelaporan (integer, primary key)
- nis (integer, foreign key ke siswas.nis)
- id_kategori (integer, foreign key ke kategoris.id_kategori)
- lokasi (varchar(50))
- ket (varchar(50))
- timestamps

## File yang Dimodifikasi

### Database Migrations
1. `2014_10_12_000000_create_users_table.php` - Revisi struktur
2. `2026_01_13_000000_create_siswas_table.php` - Revisi struktur
3. `2026_01_13_000001_create_kategoris_table.php` - Revisi struktur
4. `2026_01_27_000001_rename_pengaduans_to_aspirasis.php` - Revisi struktur
5. `2026_01_27_000002_create_input_aspirasis_table.php` - Revisi struktur

### Models
1. `app/Models/User.php` - Update fillable
2. `app/Models/Siswa.php` - Update primary key, fillable, dan relationships
3. `app/Models/Kategori.php` - Update primary key, fillable, dan relationships
4. `app/Models/Aspirasi.php` - Update primary key, fillable, dan relationships
5. `app/Models/InputAspirasi.php` - Update primary key, fillable, dan relationships

### Controllers
1. `app/Http/Controllers/AspirasiController.php`
   - Update validasi menggunakan kolom 'ket' (bukan 'keterangan')
   - Update foreign key references dari 'id' menjadi 'id_kategori'
   - Update enum status dari 'pending, diproses, selesai' menjadi 'Menunggu, Proses, Selesai'

2. `app/Http/Controllers/SiswaController.php`
   - Hapus kolom 'jurusan'
   - Update primary key dari 'id' menjadi 'nis'
   - Update validasi NIS sebagai integer

3. `app/Http/Controllers/KategoriController.php`
   - Update kolom dari 'nama' menjadi 'ket_kategori'
   - Hapus unique constraint

## Catatan Penting

1. **Foreign Key References:**
   - Aspirasis.id_kategori → Kategoris.id_kategori (bukan id)
   - InputAspirasis.id_kategori → Kategoris.id_kategori (bukan id)
   - InputAspirasis.nis → Siswas.nis (bukan user_id)

2. **Primary Keys:**
   - Siswas.nis (integer)
   - Kategoris.id_kategori (integer)
   - Aspirasis.id_aspirasi (integer)
   - InputAspirasis.id_pelaporan (integer)

3. **Enum Values:**
   - Status aspirasi: 'Menunggu', 'Proses', 'Selesai'

4. **Data Types:**
   - nis: integer(10)
   - kelas: varchar(10)
   - ket_kategori: varchar(30)
   - lokasi: varchar(50)
   - ket: varchar(50)

## Next Steps

Jalankan migration dengan perintah:
```bash
php artisan migrate:fresh --seed
```

Atau jika ingin hanya reset tanpa seed:
```bash
php artisan migrate:fresh
```
