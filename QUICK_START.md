# 🚀 Quick Start Guide - Serba Ada E-commerce

## ⚡ Instalasi Cepat (5 Menit)

### 1. Prerequisites
```bash
# Pastikan sudah terinstall:
- PHP 8.2+
- Composer
- MySQL 8.0+
- Node.js 18+
```

### 2. Setup Database
```sql
-- Buat database MySQL
CREATE DATABASE serba_ada;
```

### 3. Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies (opsional)
npm install
```

### 4. Environment Setup
```bash
# Copy environment file
cp env.example .env

# Generate app key
php artisan key:generate

# Edit .env file dengan database credentials
DB_DATABASE=serba_ada
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 5. Database Setup
```bash
# Run migrations
php artisan migrate

# Seed sample data
php artisan db:seed
```

### 6. Start Server
```bash
# Start development server
php artisan serve
```

**🎉 Website siap diakses di: http://localhost:8000**

## 👤 Login Credentials

### Admin Account
- **Email**: admin@serbaada.com
- **Password**: password

### User Account
- **Email**: john@example.com
- **Password**: password

## 🎯 Fitur Utama

### User Features
- ✅ Browse produk dengan search & filter
- ✅ Detail produk dengan gallery
- ✅ Keranjang belanja
- ✅ Checkout process
- ✅ Riwayat pesanan
- ✅ Profil pengguna

### Admin Features
- ✅ Dashboard dengan statistik
- ✅ Kelola produk (CRUD)
- ✅ Kelola kategori
- ✅ Kelola pesanan
- ✅ Update status pesanan

## 🔧 Konfigurasi Cepat

### Database Configuration
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=serba_ada
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Mail Configuration (Opsional)
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="Serba Ada"
```

## 🚀 Deployment Cepat

### Railway (Recommended)
```bash
# Install Railway CLI
npm install -g @railway/cli

# Login dan deploy
railway login
railway init
railway up
```

### Render
```bash
# Connect GitHub repository
# Deploy dengan one-click
# Configure environment variables
```

## 📱 Testing Cepat

### 1. Test User Flow
1. Register akun baru
2. Browse produk
3. Add ke keranjang
4. Checkout
5. Lihat pesanan

### 2. Test Admin Flow
1. Login sebagai admin
2. Tambah produk baru
3. Kelola kategori
4. Update status pesanan

### 3. Test API
```bash
# Test public API
curl http://localhost:8000/api/products
curl http://localhost:8000/api/categories

# Test auth API
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"john@example.com","password":"password"}'
```

## 🐛 Troubleshooting

### Common Issues

#### 1. Database Connection Error
```bash
# Check MySQL service
sudo service mysql start

# Check .env configuration
php artisan config:clear
```

#### 2. Permission Error
```bash
# Fix storage permissions
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

#### 3. Route Not Found
```bash
# Clear route cache
php artisan route:clear
php artisan config:clear
```

#### 4. Storage Link Error
```bash
# Create storage link
php artisan storage:link
```

## 📊 Sample Data

Setelah menjalankan seeder, Anda akan memiliki:

- **6 Kategori**: Elektronik, Fashion, Rumah Tangga, Olahraga, Kesehatan, Buku
- **10 Produk**: Smartphone, Laptop, Headphone, Kaos, Sepatu, Jaket, Blender, Vacuum, Dumbbell, Yoga Mat
- **2 User**: Admin dan User sample
- **Sample Orders**: Data pesanan untuk testing

## 🔗 Useful Commands

```bash
# Development
php artisan serve
php artisan migrate:fresh --seed
php artisan tinker

# Cache Management
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Database
php artisan migrate
php artisan migrate:rollback
php artisan db:seed

# Production
php artisan config:cache
php artisan route:cache
php artisan view:cache
composer install --optimize-autoloader --no-dev
```

## 📚 Documentation

- **INSTALLATION.md** - Panduan instalasi lengkap
- **DEPLOYMENT.md** - Panduan deployment ke production
- **TESTING.md** - Panduan testing menyeluruh
- **OPTIMIZATION.md** - Panduan optimasi performa
- **FEATURES.md** - Detail semua fitur
- **API.md** - Dokumentasi API lengkap

## 🎯 Next Steps

1. **Customize**: Sesuaikan dengan brand Anda
2. **Deploy**: Deploy ke production
3. **Integrate**: Integrasi payment gateway
4. **Monitor**: Setup monitoring dan analytics
5. **Scale**: Optimasi untuk traffic tinggi

---

**🎉 Selamat! Serba Ada E-commerce siap digunakan!**

Untuk panduan lengkap, lihat dokumentasi di file-file .md yang tersedia.
