# 🔐 Authentication System Documentation

Sistem autentikasi lengkap untuk Laravel dengan Tailwind CSS.

## 📋 Fitur

- ✅ **Register** - Pendaftaran user baru dengan validasi
- ✅ **Login** - Masuk dengan email dan password
- ✅ **Logout** - Keluar dari sistem dengan aman
- ✅ **Dashboard** - Halaman dashboard untuk user yang terautentikasi
- ✅ **Remember Me** - Fitur ingat saya saat login
- ✅ **Protected Routes** - Route yang dilindungi dengan middleware auth
- ✅ **Responsive Design** - Menggunakan Tailwind CSS CDN
- ✅ **Beautiful UI** - Desain modern dengan gradient dan animasi

## 🚀 Setup & Instalasi

### 1. Migrate Database

Pastikan database sudah dikonfigurasi di file `.env`, kemudian jalankan migration:

```bash
php artisan migrate
```

Migration akan membuat tabel `users` dengan struktur:
- `id` - Primary key
- `name` - Nama lengkap user
- `email` - Email (unique)
- `password` - Password (hashed)
- `remember_token` - Token untuk remember me
- `created_at` & `updated_at` - Timestamps

### 2. Jalankan Server

```bash
php artisan serve
```

Server akan berjalan di `http://localhost:8000`

## 📂 Struktur File

```
tugas/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── AuthController.php          # Controller untuk autentikasi
│   └── Models/
│       └── User.php                        # Model User
├── resources/
│   └── views/
│       ├── auth/
│       │   ├── register.blade.php          # Halaman register
│       │   ├── login.blade.php             # Halaman login
│       │   └── dashboard.blade.php         # Halaman dashboard
│       └── layouts/
│           ├── head.blade.php              # Template head
│           └── app.blade.php               # Layout utama dengan navbar
└── routes/
    └── web.php                             # Routing
```

## 🔗 Routes (Endpoint)

### Public Routes (Guest)

| Method | URL | Action | Deskripsi |
|--------|-----|--------|-----------|
| GET | `/register` | `showRegisterForm` | Menampilkan form register |
| POST | `/register` | `register` | Proses registrasi user |
| GET | `/login` | `showLoginForm` | Menampilkan form login |
| POST | `/login` | `login` | Proses login user |

### Protected Routes (Auth)

| Method | URL | Action | Deskripsi |
|--------|-----|--------|-----------|
| GET | `/dashboard` | `dashboard` | Menampilkan dashboard user |
| POST | `/logout` | `logout` | Proses logout user |

## 💻 Cara Penggunaan

### 1. Register User Baru

1. Buka browser dan akses: `http://localhost:8000/register`
2. Isi form dengan:
   - **Full Name**: Nama lengkap Anda
   - **Email**: Email valid (contoh: user@example.com)
   - **Password**: Minimal 8 karakter
   - **Confirm Password**: Ulangi password yang sama
3. Klik tombol **"Create Account"**
4. Jika berhasil, akan otomatis login dan diarahkan ke dashboard

### 2. Login

1. Buka browser dan akses: `http://localhost:8000/login`
2. Isi form dengan:
   - **Email**: Email yang sudah terdaftar
   - **Password**: Password Anda
   - **Remember Me**: (Opsional) Centang jika ingin tetap login
3. Klik tombol **"Sign In"**
4. Jika berhasil, akan diarahkan ke dashboard

### 3. Dashboard

Setelah login, Anda akan melihat:
- **Welcome Card**: Informasi sambutan dengan nama user
- **Stats Cards**: Status akun, tanggal bergabung, dan waktu login terakhir
- **Quick Links**: Akses cepat ke halaman Home, Sensors, dan About
- **Account Information**: Detail informasi akun Anda

### 4. Logout

Untuk keluar dari sistem:
1. Klik dropdown user di navbar (pojok kanan atas)
2. Pilih **"Logout"**
3. Atau klik tombol **"Logout"** di navbar

## 🛡️ Keamanan & Validasi

### Validasi Register

```php
- name: required, string, max 255 karakter
- email: required, email valid, unique, max 255 karakter
- password: required, minimal 8 karakter, harus dikonfirmasi
```

### Validasi Login

```php
- email: required, format email valid
- password: required
```

### Password Hashing

Password otomatis di-hash menggunakan `Hash::make()` saat registrasi:

```php
'password' => Hash::make($request->password)
```

### Session Management

- Session di-regenerate setelah login untuk mencegah session fixation
- Token CSRF otomatis di-generate untuk setiap form
- Session di-invalidate saat logout

## 🎨 Tailwind CSS

Proyek ini menggunakan **Tailwind CSS CDN** untuk styling:

```html
<script src="https://cdn.tailwindcss.com"></script>
```

### Custom Colors

```javascript
tailwind.config = {
    theme: {
        extend: {
            colors: {
                primary: '#667eea',
                secondary: '#764ba2',
            }
        }
    }
}
```

### Alpine.js

Untuk interaktivitas (dropdown, modal, dll):

```html
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
```

## 📝 Contoh Penggunaan dalam Code

### Cek User Sudah Login

```php
// Dalam controller atau route
if (Auth::check()) {
    // User sudah login
}
```

### Ambil Data User yang Login

```php
// Dalam controller
$user = Auth::user();
$userName = $user->name;
$userEmail = $user->email;
```

### Dalam Blade Template

```blade
@auth
    <p>Welcome, {{ Auth::user()->name }}</p>
@endauth

@guest
    <a href="{{ route('login') }}">Login</a>
@endguest
```

### Protect Route

```php
// Dalam routes/web.php
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard']);
    Route::get('/profile', [ProfileController::class, 'index']);
});
```

## 🔧 Kustomisasi

### Mengubah Redirect Setelah Login

Edit `AuthController.php`, method `login()`:

```php
return redirect()->intended(route('dashboard'));
// Ubah 'dashboard' dengan route yang diinginkan
```

### Menambah Field di Form Register

1. Tambahkan input di `register.blade.php`
2. Update validasi di `AuthController.php`
3. Tambahkan field di `$fillable` pada `User.php`
4. Buat migration untuk menambah kolom di tabel users

### Mengubah Tema Warna

Edit file `layouts/app.blade.php` atau `layouts/head.blade.php`:

```javascript
tailwind.config = {
    theme: {
        extend: {
            colors: {
                primary: '#your-color',
                secondary: '#your-color',
            }
        }
    }
}
```

## 🧪 Testing

### Test Manual

1. **Register dengan email yang sudah ada** - Harus gagal dengan pesan error
2. **Login dengan kredensial salah** - Harus gagal dengan pesan error
3. **Akses dashboard tanpa login** - Harus redirect ke login
4. **Logout** - Harus kembali ke halaman login

### Test dengan Tinker

```bash
php artisan tinker

# Membuat user baru
User::create([
    'name' => 'Test User',
    'email' => 'test@example.com',
    'password' => Hash::make('password123')
]);

# Cek semua user
User::all();

# Cari user by email
User::where('email', 'test@example.com')->first();
```

## 🐛 Troubleshooting

### Error: "Class 'Auth' not found"

Tambahkan di bagian atas controller:
```php
use Illuminate\Support\Facades\Auth;
```

### Error: "Class 'Hash' not found"

Tambahkan di bagian atas controller:
```php
use Illuminate\Support\Facades\Hash;
```

### Session tidak tersimpan

Pastikan:
1. File `.env` sudah dikonfigurasi dengan benar
2. Session driver sudah diset (default: file)
3. Folder `storage/framework/sessions` writable

```bash
php artisan config:clear
php artisan cache:clear
```

### Tailwind CSS tidak muncul

Periksa koneksi internet, karena menggunakan CDN. Atau ganti dengan local installation.

## 📚 Referensi

- [Laravel Authentication Documentation](https://laravel.com/docs/authentication)
- [Tailwind CSS Documentation](https://tailwindcss.com/docs)
- [Alpine.js Documentation](https://alpinejs.dev/)

## 👨‍💻 Author

Dibuat untuk project Laravel dengan ❤️

---

**Happy Coding! 🚀**
