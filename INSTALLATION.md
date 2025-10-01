# Panduan Instalasi Serba Ada E-commerce

## 📋 Persyaratan Sistem

- PHP 8.2 atau lebih tinggi
- Composer
- MySQL 8.0 atau lebih tinggi
- Node.js 18+ (untuk asset compilation)
- Web server (Apache/Nginx)

## 🚀 Langkah-langkah Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/your-username/serba-ada.git
cd serba-ada
```

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies (jika ada)
npm install
```

### 3. Setup Environment

```bash
# Copy environment file
cp env.example .env

# Generate application key
php artisan key:generate
```

### 4. Konfigurasi Database

Edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=serba_ada
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 5. Setup Database

```bash
# Jalankan migrasi
php artisan migrate

# Jalankan seeder untuk data sample
php artisan db:seed
```

### 6. Setup Storage

```bash
# Buat symbolic link untuk storage
php artisan storage:link
```

### 7. Compile Assets (Opsional)

```bash
# Compile CSS dan JS
npm run build
```

### 8. Jalankan Server

```bash
# Development server
php artisan serve
```

Aplikasi akan berjalan di `http://localhost:8000`

## 👤 Akun Default

Setelah menjalankan seeder, Anda dapat login dengan:

**Admin:**
- Email: admin@serbaada.com
- Password: password

**User:**
- Email: john@example.com
- Password: password

## 🔧 Konfigurasi Tambahan

### 1. File Upload

Pastikan direktori `storage/app/public` dapat ditulis:

```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

### 2. Queue Configuration (Opsional)

Jika menggunakan queue untuk email:

```bash
# Install supervisor atau gunakan queue worker
php artisan queue:work
```

### 3. Cache Configuration

```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

## 🐛 Troubleshooting

### Error: "Class not found"

```bash
# Regenerate autoload
composer dump-autoload
```

### Error: "Permission denied"

```bash
# Set permission untuk storage dan cache
sudo chown -R www-data:www-data storage
sudo chown -R www-data:www-data bootstrap/cache
```

### Error: "Database connection failed"

1. Pastikan MySQL service berjalan
2. Periksa konfigurasi database di `.env`
3. Pastikan database `serba_ada` sudah dibuat

### Error: "Storage link failed"

```bash
# Hapus link lama dan buat ulang
rm public/storage
php artisan storage:link
```

## 📁 Struktur Direktori

```
serba-ada/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   └── Api/
│   │   └── Middleware/
│   └── Models/
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── layouts/
│       ├── components/
│       ├── auth/
│       ├── products/
│       ├── cart/
│       ├── orders/
│       └── admin/
├── routes/
│   ├── web.php
│   └── api.php
└── public/
    ├── images/
    └── storage/
```

## 🔒 Security Checklist

- [ ] Ubah password default admin
- [ ] Set APP_DEBUG=false di production
- [ ] Konfigurasi HTTPS
- [ ] Set permission file yang tepat
- [ ] Update dependencies secara rutin

## 📊 Performance Optimization

### 1. Cache Configuration

```bash
# Set cache driver ke Redis atau Memcached
CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis
```

### 2. Database Optimization

```bash
# Optimize database
php artisan optimize
```

### 3. Asset Optimization

```bash
# Minify assets
npm run production
```

## 🚀 Production Deployment

Lihat file `DEPLOYMENT.md` untuk panduan deployment ke production.

## 📞 Support

Jika mengalami masalah:

1. Periksa log error di `storage/logs/`
2. Pastikan semua persyaratan sistem terpenuhi
3. Periksa konfigurasi environment
4. Konsultasikan dokumentasi Laravel

## 🔄 Update

Untuk update aplikasi:

```bash
# Pull perubahan terbaru
git pull origin main

# Update dependencies
composer install
npm install

# Jalankan migrasi baru
php artisan migrate

# Clear cache
php artisan optimize
```

---

**Catatan:** Panduan ini untuk instalasi di environment development. Untuk production, ikuti panduan di `DEPLOYMENT.md`.
