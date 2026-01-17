# UAS Keamanan Data dan Informasi - Praktikum

## 📋 IDENTITAS
- **Nama:** [Muh Irza Febriansyah]
- **NIM:** [C2C023114]
- **Kelas:** D
- **Mata Kuliah:** IF2350073 - Keamanan Data dan Informasi (Praktikum)
- **Dosen Penguji:** Dr. Dhendra Marutho, S.Kom., M.Kom

## 🎯 DESKRIPSI PROYEK
Aplikasi web simulasi keamanan dengan dua versi:
- **`/vulnerable`** - Versi dengan kerentanan keamanan (untuk edukasi)
- **`/secure`** - Versi aman dengan implementasi mitigasi

## 🔓 DESKRIPSI KERENTANAN

### 1. BRUTE FORCE ATTACK
**Modul:** Login System  
**Deskripsi:** Sistem login tidak memiliki pembatasan percobaan, memungkinkan serangan brute force untuk menebak password.
- Tidak ada rate limiting
- Password disimpan plaintext di database
- Tidak ada account lockout mechanism
- Rentan SQL Injection melalui parameter username

### 2. CROSS-SITE SCRIPTING (XSS)
**Modul:** Comment System  
**Deskripsi:** Input komentar langsung ditampilkan tanpa sanitasi, memungkinkan eksekusi JavaScript.
- Output tanpa encoding (`htmlspecialchars()`)
- Input langsung disimpan ke database
- Stored XSS - script tersimpan permanen
- Dapat mencuri cookies, redirect users, deface website

### 3. LOCAL FILE INCLUSION (LFI)
**Modul:** File Viewer  
**Deskripsi:** Parameter file tidak divalidasi, memungkinkan akses ke file sistem.
- Path traversal melalui parameter `?file=`
- Dapat membaca file sensitif sistem (`/etc/passwd`, config files)
- Tidak ada whitelist validation
- Directory traversal attacks possible

### 4. SERVER-SIDE REQUEST FORGERY (SSRF)
**Modul:** URL Fetcher  
**Deskripsi:** URL di-fetch tanpa validasi, memungkinkan akses ke internal network.
- Dapat mengakses internal services
- Bisa membaca cloud metadata (AWS/GCP/Azure)
- Tidak ada URL scheme restriction
- Port scanning internal network possible

### 5. SQL INJECTION
**Modul:** Login & Comment System  
**Deskripsi:** Query SQL menggunakan string concatenation yang rentan injection.
- Input langsung dimasukkan ke query SQL
- Tidak menggunakan prepared statements
- Bypass authentication possible
- Data manipulation/delete possible

### 6. CROSS-SITE REQUEST FORGERY (CSRF)
**Modul:** All Forms  
**Deskripsi:** Form tidak memiliki CSRF token protection.
- Tidak ada token validation
- Dapat memaksa user melakukan actions tanpa consent
- State-changing operations vulnerable

## 🛡️ TEKNIK MITIGASI YANG DITERAPKAN

### 1. RATE LIMITING & ACCOUNT LOCKOUT
```php
// secure/rate_limit.php Line 10-38
private $max_attempts = 5;     // 5 percobaan per menit
private $time_window = 60;     // Time window 60 detik