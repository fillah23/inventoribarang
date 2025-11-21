# Setup Login - Inventory Management System

## User Default yang Sudah Dibuat

**Email:** admin@inventory.com  
**Password:** password

## Cara Menggunakan Sistem

1. **Akses aplikasi** di browser: `http://localhost:8000`
2. Sistem akan otomatis redirect ke halaman **login** jika belum login
3. Masukkan email dan password
4. Setelah login, akan langsung ke halaman **Data Barang** (`/barang`)
5. Semua halaman dilindungi oleh autentikasi
6. Klik tombol **Logout** di sidebar untuk keluar

## Fitur Autentikasi

✅ Halaman login modern dengan validasi  
✅ Remember me (ingat saya)  
✅ Session management  
✅ Protected routes dengan middleware  
✅ Auto redirect ke login jika belum authenticated  
✅ Auto redirect ke /barang setelah login  
✅ Logout dengan konfirmasi SweetAlert  
✅ Menampilkan nama user di sidebar  

## Route Structure

```
Public Routes:
- GET  /login       → Halaman login
- POST /login       → Proses login

Protected Routes (Require Auth):
- GET  /            → Redirect ke /barang
- GET  /barang      → Data barang
- GET  /laporan     → Laporan transaksi
- POST /logout      → Logout
```

## Testing

Untuk menambah user baru, gunakan seeder atau register manual via tinker:

```bash
php artisan tinker
```

```php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

User::create([
    'name' => 'Nama User',
    'email' => 'user@example.com',
    'password' => Hash::make('password123')
]);
```
