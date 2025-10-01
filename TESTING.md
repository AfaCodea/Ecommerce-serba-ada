# 🧪 Panduan Testing Serba Ada E-commerce

## 📋 Checklist Testing

### ✅ Backend Testing

#### 1. Database Migration
```bash
# Test migrasi database
php artisan migrate:fresh
php artisan migrate:status

# Test rollback
php artisan migrate:rollback
php artisan migrate
```

#### 2. Seeder Testing
```bash
# Test seeder
php artisan db:seed --class=DatabaseSeeder
php artisan db:seed --class=CategorySeeder
php artisan db:seed --class=ProductSeeder

# Test dengan fresh database
php artisan migrate:fresh --seed
```

#### 3. Model Testing
```bash
# Test model relationships
php artisan tinker

# Di dalam tinker:
User::first()->orders
Product::first()->category
Order::first()->items
Category::first()->products
```

#### 4. Route Testing
```bash
# Test web routes
php artisan route:list

# Test API routes
php artisan route:list --path=api
```

### ✅ Frontend Testing

#### 1. View Testing
- [ ] Halaman home menampilkan produk
- [ ] Halaman produk dengan filter dan search
- [ ] Detail produk dengan gallery
- [ ] Keranjang belanja berfungsi
- [ ] Checkout process lengkap
- [ ] Login/Register form
- [ ] Admin dashboard
- [ ] Admin CRUD produk
- [ ] Admin CRUD kategori
- [ ] Admin kelola pesanan

#### 2. Responsive Testing
- [ ] Mobile (320px - 768px)
- [ ] Tablet (768px - 1024px)
- [ ] Desktop (1024px+)

#### 3. Browser Testing
- [ ] Chrome
- [ ] Firefox
- [ ] Safari
- [ ] Edge

### ✅ API Testing

#### 1. Public API Endpoints
```bash
# Test produk API
curl -X GET http://localhost:8000/api/products
curl -X GET http://localhost:8000/api/products/1
curl -X GET http://localhost:8000/api/categories
```

#### 2. Authentication API
```bash
# Test register
curl -X POST http://localhost:8000/api/register \
  -H "Content-Type: application/json" \
  -d '{"name":"Test User","email":"test@example.com","password":"password","password_confirmation":"password"}'

# Test login
curl -X POST http://localhost:8000/api/login \
  -H "Content-Type: application/json" \
  -d '{"email":"test@example.com","password":"password"}'
```

#### 3. Protected API Endpoints
```bash
# Test dengan token
curl -X GET http://localhost:8000/api/user \
  -H "Authorization: Bearer YOUR_TOKEN"

curl -X GET http://localhost:8000/api/cart \
  -H "Authorization: Bearer YOUR_TOKEN"
```

### ✅ Security Testing

#### 1. Authentication
- [ ] Login dengan kredensial salah
- [ ] Register dengan email yang sudah ada
- [ ] Password validation
- [ ] Session management

#### 2. Authorization
- [ ] User tidak bisa akses admin panel
- [ ] Admin bisa akses semua fitur
- [ ] User hanya bisa lihat pesanan sendiri

#### 3. Input Validation
- [ ] SQL injection prevention
- [ ] XSS protection
- [ ] CSRF protection
- [ ] File upload validation

### ✅ Performance Testing

#### 1. Database Performance
```bash
# Test query performance
php artisan tinker
DB::enableQueryLog();
Product::with('category')->get();
DB::getQueryLog();
```

#### 2. Page Load Testing
- [ ] Home page < 3 detik
- [ ] Product page < 2 detik
- [ ] Admin dashboard < 2 detik

### ✅ Error Handling Testing

#### 1. 404 Errors
- [ ] Produk tidak ditemukan
- [ ] Halaman tidak ada
- [ ] API endpoint tidak ada

#### 2. 500 Errors
- [ ] Database connection error
- [ ] Server error handling
- [ ] Error logging

## 🐛 Common Issues & Solutions

### Issue 1: Migration Error
```bash
# Error: Table already exists
php artisan migrate:fresh
php artisan db:seed
```

### Issue 2: Permission Error
```bash
# Error: Permission denied
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

### Issue 3: Route Not Found
```bash
# Error: Route not found
php artisan route:clear
php artisan config:clear
php artisan cache:clear
```

### Issue 4: Database Connection
```bash
# Error: Database connection failed
# Check .env file:
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=serba_ada
DB_USERNAME=root
DB_PASSWORD=your_password
```

### Issue 5: Storage Link
```bash
# Error: Storage link not found
php artisan storage:link
```

## 📊 Testing Checklist

### Pre-Deployment Testing
- [ ] All migrations run successfully
- [ ] All seeders work correctly
- [ ] All routes are accessible
- [ ] All forms submit correctly
- [ ] All CRUD operations work
- [ ] Authentication works
- [ ] Authorization works
- [ ] Responsive design works
- [ ] No console errors
- [ ] No PHP errors in logs

### Post-Deployment Testing
- [ ] Website loads correctly
- [ ] Database connection works
- [ ] File uploads work
- [ ] Email sending works
- [ ] SSL certificate works
- [ ] Performance is acceptable
- [ ] Error pages work correctly

## 🔧 Testing Tools

### 1. Laravel Testing
```bash
# Run tests
php artisan test

# Run specific test
php artisan test --filter=ProductTest
```

### 2. Browser Testing
- **Chrome DevTools**: Network, Console, Performance
- **Lighthouse**: Performance audit
- **Postman**: API testing

### 3. Database Testing
```bash
# Database testing
php artisan tinker
DB::table('users')->count()
DB::table('products')->count()
DB::table('orders')->count()
```

## 📝 Test Cases

### Test Case 1: User Registration
1. Go to `/register`
2. Fill form with valid data
3. Submit form
4. Check if user is created in database
5. Check if user is logged in
6. Check redirect to home page

### Test Case 2: Product Purchase
1. Login as user
2. Browse products
3. Add product to cart
4. Go to cart page
5. Proceed to checkout
6. Fill shipping address
7. Select payment method
8. Confirm order
9. Check if order is created
10. Check if cart is cleared

### Test Case 3: Admin Product Management
1. Login as admin
2. Go to admin panel
3. Navigate to products
4. Create new product
5. Edit existing product
6. Delete product
7. Check if changes are reflected

## 🚀 Automated Testing

### Unit Tests
```php
// tests/Unit/ProductTest.php
public function test_product_has_category()
{
    $product = Product::factory()->create();
    $this->assertInstanceOf(Category::class, $product->category);
}
```

### Feature Tests
```php
// tests/Feature/ProductTest.php
public function test_user_can_view_products()
{
    $response = $this->get('/products');
    $response->assertStatus(200);
    $response->assertSee('Semua Produk');
}
```

### API Tests
```php
// tests/Feature/ApiTest.php
public function test_api_returns_products()
{
    $response = $this->get('/api/products');
    $response->assertStatus(200);
    $response->assertJsonStructure(['success', 'data', 'message']);
}
```

---

**Catatan**: Lakukan testing secara menyeluruh sebelum deployment ke production. Pastikan semua fitur berfungsi dengan baik dan tidak ada error yang kritis.
