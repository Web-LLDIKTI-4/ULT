# Setup Printer Lokal dengan Database Production

## Penjelasan Sistem

Halaman print antrian (`/antrian/print`) digunakan di **komputer lokal kantor** sebagai **media printer saja**. Ketika tombol "Cetak Nomor Antrian" diklik:

1. ✅ Data antrian **langsung tersimpan ke database PRODUCTION** (bukan lokal)
2. ✅ Struk antrian **dicetak di printer lokal kantor**
3. ✅ Tidak ada data yang tersimpan ke database lokal

## Langkah Setup

### 1. Upload File Proxy ke Server Production

Upload file `public/mysql-proxy.php` ke server production:
```
https://ult.lldikti4.id/api/mysql-proxy.php
```

### 2. Setup Environment Variables di Server Production

Buat file `.env` di server production dengan konfigurasi:

```env
MYSQL_PROXY_API_TOKEN=646f58b8-c0dd-4cb4-b582-b36c182b233e
MYSQL_PROXY_DB_HOST=localhost
MYSQL_PROXY_DB_NAME=db_ultlldikti4
MYSQL_PROXY_DB_USER=db_ultlldikti4
MYSQL_PROXY_DB_PASS=YFtXbPtCJyfLWkKJ
```

**PENTING:** 
- Ganti nilai-nilai di atas sesuai dengan kredensial database production Anda
- Pastikan file `.env` tidak accessible dari public (tambahkan ke `.htaccess` jika perlu)

### 3. Setup Environment Variables di Komputer Lokal Kantor

Edit file `.env` di aplikasi lokal kantor, tambahkan:

```env
# Production API Configuration
PRODUCTION_API_URL=https://ult.lldikti4.id/api/mysql-proxy.php
PRODUCTION_API_TOKEN=646f58b8-c0dd-4cb4-b582-b36c182b233e
SYNC_TO_PRODUCTION=true

# Printer Configuration
PRINTER_ID=XP-80C
PRINTER_PORT=9100
PRINT_LOGO=true
PRINT_QR_CODE=true
```

**Catatan:**
- `PRODUCTION_API_URL`: URL ke file mysql-proxy.php yang sudah diupload
- `PRODUCTION_API_TOKEN`: Harus **SAMA PERSIS** dengan token di server production
- `SYNC_TO_PRODUCTION`: Set `true` untuk aktifkan sync ke production
- `PRINTER_ID`: Nama printer yang terdaftar di Windows (lihat di Control Panel > Devices and Printers)
- `PRINTER_PORT`: Port printer thermal (default 9100)

### 4. Test Koneksi

Setelah setup selesai, test koneksi dengan:

```bash
php artisan tinker
```

Lalu jalankan:
```php
$api = app(\App\Services\ProductionApiClient::class);
$result = $api->testConnection();
print_r($result);
```

Jika berhasil, Anda akan melihat:
```php
Array
(
    [success] => 1
    [message] => Connection successful
    [data] => Array(...)
)
```

### 5. Test Print Antrian

1. Buka browser di komputer lokal kantor
2. Akses: `http://localhost:8000/antrian/print`
3. Klik tombol "Cetak Nomor Antrian"
4. Periksa:
   - ✅ Struk tercetak di printer lokal
   - ✅ Data antrian tersimpan di database production (cek di server)
   - ✅ Tidak ada data di database lokal (cek tabel `queues` lokal tetap kosong)

## Troubleshooting

### Error: "Production API tidak aktif"

**Penyebab:** Konfigurasi API tidak lengkap atau `SYNC_TO_PRODUCTION=false`

**Solusi:**
1. Pastikan file `.env` sudah diisi dengan benar
2. Jalankan `php artisan config:clear` untuk clear cache config
3. Pastikan `SYNC_TO_PRODUCTION=true`

### Error: "Gagal terhubung ke database production"

**Penyebab:** 
- Server production tidak bisa diakses
- Token salah
- File mysql-proxy.php belum diupload

**Solusi:**
1. Cek apakah URL production bisa diakses: `curl https://ult.lldikti4.id/api/mysql-proxy.php`
2. Pastikan token di lokal sama dengan di server production
3. Cek file log di `storage/logs/laravel.log` untuk detail error

### Error: "Gagal mencetak struk"

**Penyebab:**
- Printer tidak terhubung
- Nama printer salah
- Driver printer belum terinstall

**Solusi:**
1. Cek apakah printer sudah terhubung dan menyala
2. Cek nama printer di Windows: Control Panel > Devices and Printers
3. Update `PRINTER_ID` di `.env` sesuai nama printer di Windows
4. Install driver printer thermal jika belum

### Data Tidak Tersimpan di Production

**Penyebab:**
- Koneksi ke production gagal
- Query SQL error
- Token expired atau salah

**Solusi:**
1. Cek log di `storage/logs/laravel.log`
2. Test koneksi API dengan tinker (lihat langkah 4)
3. Periksa konfigurasi database di server production

## Keamanan

### Proteksi API Token

**DI SERVER PRODUCTION:**
```apache
# .htaccess - Protect .env file
<Files ".env">
    Order allow,deny
    Deny from all
</Files>
```

### Firewall Rules (Opsional)

Jika ingin membatasi akses API hanya dari IP kantor tertentu, tambahkan di `.htaccess` server production:

```apache
<Files "mysql-proxy.php">
    Order Deny,Allow
    Deny from all
    Allow from 203.0.113.10  # IP Kantor Anda
</Files>
```

### Generate Token Baru

Untuk keamanan lebih baik, generate token baru:

```bash
# Di terminal/command prompt
php -r "echo bin2hex(random_bytes(16));"
```

Lalu update token di:
1. File `.env` server production (`MYSQL_PROXY_API_TOKEN`)
2. File `.env` komputer lokal kantor (`PRODUCTION_API_TOKEN`)

## Alur Kerja

```
┌─────────────────────┐
│ Komputer Lokal      │
│ (Kantor)            │
│                     │
│ Browser             │
│ /antrian/print      │
└──────────┬──────────┘
           │
           │ 1. Klik "Cetak"
           │
           ▼
┌──────────────────────┐
│ PrintAntrianController│
│ (Lokal)               │
│                       │
│ - Generate nomor      │
│ - Cek duplikat        │
└──────────┬────────────┘
           │
           │ 2. POST request via ProductionApiClient
           │
           ▼
┌──────────────────────────┐
│ Server Production         │
│ mysql-proxy.php          │
│                          │
│ - Autentikasi token      │
│ - Insert ke DB           │
│ - Return response        │
└──────────┬───────────────┘
           │
           │ 3. Success response
           │
           ▼
┌──────────────────────┐
│ Printer Lokal        │
│                      │
│ - Cetak struk        │
│ - Nomor antrian      │
└──────────────────────┘
```

## Monitoring

### Log Production API

Untuk memantau request ke production API, lihat log di `storage/logs/laravel.log`:

```bash
tail -f storage/logs/laravel.log | grep "Queue synced to production"
```

### Log Printer

Untuk memantau status printer:

```bash
tail -f storage/logs/laravel.log | grep "Print"
```

## FAQ

**Q: Apakah data antrian tersimpan di database lokal?**  
A: Tidak. Data hanya tersimpan di database production. Database lokal tidak digunakan untuk halaman print ini.

**Q: Bagaimana jika koneksi internet terputus?**  
A: Print akan gagal karena tidak bisa terhubung ke database production. Pastikan koneksi internet stabil.

**Q: Apakah bisa print offline?**  
A: Tidak. Sistem ini memerlukan koneksi internet untuk write ke database production. Jika ingin offline, gunakan mode lokal dengan `SYNC_TO_PRODUCTION=false` (tapi data akan tersimpan di database lokal, bukan production).

**Q: Bagaimana cara backup data?**  
A: Backup dilakukan di server production karena data tersimpan di sana. Tidak perlu backup database lokal.

**Q: Apakah printer harus terhubung ke internet?**  
A: Tidak. Printer hanya perlu terhubung ke komputer lokal (via USB/LAN). Yang perlu internet adalah komputer lokal untuk terhubung ke API production.
