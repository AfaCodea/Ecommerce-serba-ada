# 🔐 **INFORMASI LOGIN APLIKASI SERBA ADA**

## ✅ **Login Credentials**

### **👨‍💼 ADMIN LOGIN**
```
Email: admin@serbaada.com
Password: password
Role: Admin
```

**Akses Admin Panel**: http://localhost:8000/admin

**Fitur Admin**:
- ✅ Dashboard dengan statistik
- ✅ Manajemen Produk (CRUD)
- ✅ Manajemen Kategori (CRUD)
- ✅ Manajemen Pesanan
- ✅ Update Status Pesanan

---

### **👤 USER LOGIN**
```
Email: john@example.com
Password: password
Role: User
```

**Fitur User**:
- ✅ Belanja Produk
- ✅ Keranjang Belanja
- ✅ Checkout
- ✅ Riwayat Pesanan
- ✅ Profil User

---

## 🚀 **Cara Login**

### **1. Akses Halaman Login**
```
URL: http://localhost:8000/login
```

### **2. Masukkan Credentials**
- **Admin**: admin@serbaada.com / password
- **User**: john@example.com / password

### **3. Redirect Setelah Login**
- **Admin**: Otomatis redirect ke `/admin`
- **User**: Otomatis redirect ke `/` (home)

---

## 🎯 **URL Penting**

### **Frontend (User)**
```
Home: http://localhost:8000/
Produk: http://localhost:8000/products
Login: http://localhost:8000/login
Register: http://localhost:8000/register
Keranjang: http://localhost:8000/cart
Checkout: http://localhost:8000/checkout
Pesanan: http://localhost:8000/orders
Profil: http://localhost:8000/profile
```

### **Backend (Admin)**
```
Admin Dashboard: http://localhost:8000/admin
Admin Produk: http://localhost:8000/admin/products
Admin Kategori: http://localhost:8000/admin/categories
Admin Pesanan: http://localhost:8000/admin/orders
Admin Stats: http://localhost:8000/admin/stats
```

### **API Endpoints**
```
API Produk: http://localhost:8000/api/products
API Kategori: http://localhost:8000/api/categories
API Login: http://localhost:8000/api/login
API Register: http://localhost:8000/api/register
API Keranjang: http://localhost:8000/api/cart
API Pesanan: http://localhost:8000/api/orders
```

---

## 🔧 **Database Schema**

### **Users Table**
```sql
- id (Primary Key)
- name (VARCHAR)
- email (VARCHAR, UNIQUE)
- password (HASHED)
- phone (VARCHAR)
- address (TEXT)
- role (VARCHAR)
- is_admin (BOOLEAN) -- NEW!
- email_verified_at (TIMESTAMP)
- created_at (TIMESTAMP)
- updated_at (TIMESTAMP)
```

### **Admin Middleware**
```php
// app/Http/Middleware/AdminMiddleware.php
public function handle($request, Closure $next)
{
    if (!auth()->check() || !auth()->user()->is_admin) {
        return redirect('/login')->with('error', 'Akses ditolak. Hanya admin yang dapat mengakses halaman ini.');
    }
    return $next($request);
}
```

---

## 🎊 **Status Login**

**✅ Admin Login**: admin@serbaada.com / password  
**✅ User Login**: john@example.com / password  
**✅ Database**: Kolom is_admin ditambahkan  
**✅ Middleware**: AdminMiddleware berfungsi  
**✅ Routes**: Admin routes terlindungi  

---

## 🚀 **Quick Start**

1. **Start Server**:
   ```bash
   php artisan serve
   ```

2. **Login sebagai Admin**:
   - URL: http://localhost:8000/login
   - Email: admin@serbaada.com
   - Password: password

3. **Login sebagai User**:
   - URL: http://localhost:8000/login
   - Email: john@example.com
   - Password: password

**Aplikasi Serba Ada E-commerce siap digunakan dengan sistem login yang lengkap! 🔐**
