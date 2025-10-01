# Serba Ada - E-commerce Website

Website e-commerce modern yang dibangun dengan Laravel 11, Bootstrap 5, MySQL, dan di-deploy ke Netlify.

## 🏗️ Arsitektur Deployment

### Tantangan Deployment Laravel di Netlify

Netlify pada dasarnya dirancang untuk static sites dan serverless functions, bukan untuk aplikasi PHP monolitik seperti Laravel. Tantangan utama:

1. **PHP Runtime**: Netlify tidak mendukung PHP secara native
2. **Database Persistence**: Tidak ada database MySQL yang persisten
3. **File System**: Laravel membutuhkan writable storage untuk cache, logs, dll
4. **Session Management**: Memerlukan persistent storage untuk sessions

### Solusi Arsitektur yang Direkomendasikan

**Opsi A (Headless Architecture) - DIREKOMENDASIKAN:**

```
Frontend (Netlify)          Backend (Railway/Render)
├── Static HTML/CSS/JS  ←→  ├── Laravel API
├── Bootstrap 5             ├── MySQL Database  
├── Vanilla JS/Vue.js       ├── Authentication
└── Netlify Functions       └── File Storage
```

**Keuntungan:**
- Frontend dapat di-deploy ke Netlify dengan performa optimal
- Backend dapat menggunakan platform yang mendukung PHP (Railway, Render, DigitalOcean)
- Scalable dan maintainable
- CDN global untuk frontend

**Opsi B (Platform Alternatif):**
Jika ingin tetap menggunakan Laravel monolitik, gunakan:
- **Railway**: Mendukung PHP, MySQL, dan deployment otomatis
- **Render**: Platform yang mendukung Laravel dengan mudah
- **DigitalOcean App Platform**: Solusi enterprise yang robust

## 📊 Desain Database

### Skema Database MySQL

```sql
-- Tabel Users
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NULL,
    address TEXT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- Tabel Categories
CREATE TABLE categories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description TEXT NULL,
    image VARCHAR(255) NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

-- Tabel Products
CREATE TABLE products (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    description TEXT NULL,
    short_description VARCHAR(500) NULL,
    price DECIMAL(10,2) NOT NULL,
    stock_quantity INT DEFAULT 0,
    sku VARCHAR(100) UNIQUE NULL,
    category_id BIGINT UNSIGNED NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    weight DECIMAL(8,2) NULL,
    dimensions VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- Tabel Product Images
CREATE TABLE product_images (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id BIGINT UNSIGNED NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    is_primary BOOLEAN DEFAULT FALSE,
    sort_order INT DEFAULT 0,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Tabel Orders
CREATE TABLE orders (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    user_id BIGINT UNSIGNED NOT NULL,
    status ENUM('pending', 'paid', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    total_amount DECIMAL(10,2) NOT NULL,
    shipping_address TEXT NOT NULL,
    billing_address TEXT NULL,
    payment_method VARCHAR(50) NULL,
    payment_status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    notes TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Tabel Order Items
CREATE TABLE order_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id BIGINT UNSIGNED NOT NULL,
    product_id BIGINT UNSIGNED NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Tabel Cart (untuk session-based cart)
CREATE TABLE cart_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(255) NOT NULL,
    user_id BIGINT UNSIGNED NULL,
    product_id BIGINT UNSIGNED NOT NULL,
    quantity INT NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);
```

## 🚀 Rencana Pengembangan Backend (Laravel)

### 1. Setup Awal Laravel 11

```bash
# Install Laravel 11
composer create-project laravel/laravel serba-ada

# Install dependencies tambahan
composer require laravel/sanctum
composer require intervention/image
composer require spatie/laravel-permission

# Setup environment
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
```

### 2. Struktur Model & Migrasi

#### Model Product
```php
<?php
// app/Models/Product.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'short_description',
        'price', 'stock_quantity', 'sku', 'category_id',
        'is_active', 'weight', 'dimensions'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'weight' => 'decimal:2'
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class);
    }

    public function primaryImage(): HasMany
    {
        return $this->hasMany(ProductImage::class)->where('is_primary', true);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
```

#### Model Order
```php
<?php
// app/Models/Order.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'user_id', 'status', 'total_amount',
        'shipping_address', 'billing_address', 'payment_method',
        'payment_status', 'notes'
    ];

    protected $casts = [
        'total_amount' => 'decimal:2'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($order) {
            $order->order_number = 'ORD-' . strtoupper(uniqid());
        });
    }
}
```

### 3. API Routes

```php
<?php
// routes/api.php
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CartController;

// Public routes
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{product}', [ProductController::class, 'show']);
Route::get('/categories', [CategoryController::class, 'index']);

// Auth routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);
    
    // Cart routes
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart/add', [CartController::class, 'add']);
    Route::put('/cart/update/{cartItem}', [CartController::class, 'update']);
    Route::delete('/cart/remove/{cartItem}', [CartController::class, 'remove']);
    
    // Order routes
    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{order}', [OrderController::class, 'show']);
});

// Admin routes
Route::middleware(['auth:sanctum', 'role:admin'])->prefix('admin')->group(function () {
    Route::apiResource('products', Admin\ProductController::class);
    Route::apiResource('categories', Admin\CategoryController::class);
    Route::apiResource('orders', Admin\OrderController::class);
    Route::get('/dashboard/stats', [Admin\DashboardController::class, 'stats']);
});
```

### 4. Controller Examples

#### ProductController
```php
<?php
// app/Http/Controllers/Api/ProductController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with(['category', 'primaryImage'])
            ->where('is_active', true);

        // Search
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter by category
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        return response()->json([
            'data' => $query->paginate(12),
            'message' => 'Products retrieved successfully'
        ]);
    }

    public function show(Product $product)
    {
        $product->load(['category', 'images']);
        
        return response()->json([
            'data' => $product,
            'message' => 'Product retrieved successfully'
        ]);
    }
}
```

#### OrderController
```php
<?php
// app/Http/Controllers/Api/OrderController.php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string',
            'payment_method' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1'
        ]);

        DB::beginTransaction();
        try {
            $order = Order::create([
                'user_id' => auth()->id(),
                'shipping_address' => $request->shipping_address,
                'payment_method' => $request->payment_method,
                'total_amount' => 0
            ]);

            $totalAmount = 0;
            foreach ($request->items as $item) {
                $product = Product::findOrFail($item['product_id']);
                $itemTotal = $product->price * $item['quantity'];
                
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'total' => $itemTotal
                ]);
                
                $totalAmount += $itemTotal;
            }

            $order->update(['total_amount' => $totalAmount]);
            
            DB::commit();
            
            return response()->json([
                'data' => $order->load('items.product'),
                'message' => 'Order created successfully'
            ], 201);
            
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'message' => 'Failed to create order',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
```

## 🎨 Rencana Pengembangan Frontend (Bootstrap & Blade)

### Struktur File Blade

```
resources/views/
├── layouts/
│   ├── app.blade.php          # Layout utama
│   ├── admin.blade.php        # Layout admin
│   └── guest.blade.php        # Layout untuk auth
├── components/
│   ├── product-card.blade.php
│   ├── cart-item.blade.php
│   └── navbar.blade.php
├── auth/
│   ├── login.blade.php
│   ├── register.blade.php
│   └── profile.blade.php
├── products/
│   ├── index.blade.php
│   └── show.blade.php
├── cart/
│   └── index.blade.php
├── orders/
│   ├── index.blade.php
│   └── show.blade.php
└── admin/
    ├── dashboard.blade.php
    ├── products/
    │   ├── index.blade.php
    │   └── create.blade.php
    └── orders/
        └── index.blade.php
```

### Komponen Bootstrap 5 yang Digunakan

#### 1. Layout Utama (app.blade.php)
```html
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Serba Ada')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    @include('components.navbar')
    
    <main class="container-fluid">
        @yield('content')
    </main>
    
    @include('components.footer')
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
```

#### 2. Product Card Component
```html
<!-- resources/views/components/product-card.blade.php -->
<div class="card h-100 shadow-sm">
    <img src="{{ $product->primaryImage?->image_path ?? '/images/no-image.jpg' }}" 
         class="card-img-top" 
         alt="{{ $product->name }}"
         style="height: 200px; object-fit: cover;">
    
    <div class="card-body d-flex flex-column">
        <h5 class="card-title">{{ $product->name }}</h5>
        <p class="card-text text-muted small">{{ Str::limit($product->short_description, 100) }}</p>
        
        <div class="mt-auto">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="h5 text-primary">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                <small class="text-muted">Stok: {{ $product->stock_quantity }}</small>
            </div>
            
            <div class="d-grid gap-2">
                <a href="{{ route('products.show', $product->slug) }}" 
                   class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-eye"></i> Lihat Detail
                </a>
                <button class="btn btn-primary btn-sm add-to-cart" 
                        data-product-id="{{ $product->id }}">
                    <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                </button>
            </div>
        </div>
    </div>
</div>
```

#### 3. Shopping Cart Page
```html
<!-- resources/views/cart/index.blade.php -->
@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">
        <i class="fas fa-shopping-cart"></i> Keranjang Belanja
    </h2>
    
    @if($cartItems->count() > 0)
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        @foreach($cartItems as $item)
                            @include('components.cart-item', ['item' => $item])
                        @endforeach
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Ringkasan Pesanan</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Ongkir:</span>
                            <span>Rp 15.000</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total:</strong>
                            <strong>Rp {{ number_format($subtotal + 15000, 0, ',', '.') }}</strong>
                        </div>
                        
                        <a href="{{ route('checkout') }}" class="btn btn-primary w-100">
                            <i class="fas fa-credit-card"></i> Checkout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
            <h4>Keranjang Anda Kosong</h4>
            <p class="text-muted">Silakan tambahkan produk ke keranjang terlebih dahulu.</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary">
                <i class="fas fa-shopping-bag"></i> Mulai Belanja
            </a>
        </div>
    @endif
</div>
@endsection
```

#### 4. Admin Dashboard
```html
<!-- resources/views/admin/dashboard.blade.php -->
@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid py-4">
    <h2 class="mb-4">Dashboard Admin</h2>
    
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $stats['total_products'] }}</h4>
                            <p class="mb-0">Total Produk</p>
                        </div>
                        <i class="fas fa-box fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $stats['total_orders'] }}</h4>
                            <p class="mb-0">Total Pesanan</p>
                        </div>
                        <i class="fas fa-shopping-cart fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $stats['total_users'] }}</h4>
                            <p class="mb-0">Total Pengguna</p>
                        </div>
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</h4>
                            <p class="mb-0">Total Pendapatan</p>
                        </div>
                        <i class="fas fa-dollar-sign fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Orders Table -->
    <div class="card">
        <div class="card-header">
            <h5>Pesanan Terbaru</h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                            <tr>
                                <td>{{ $order->order_number }}</td>
                                <td>{{ $order->user->name }}</td>
                                <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge bg-{{ $order->status === 'pending' ? 'warning' : 'success' }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td>{{ $order->created_at->format('d/m/Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
```

## 🚀 Langkah-langkah Implementasi

### Fase 1: Setup & Database (Minggu 1)
1. ✅ Install Laravel 11 dan dependencies
2. ✅ Setup database dan migrasi
3. ✅ Buat model dan relasi
4. ✅ Setup authentication dengan Sanctum

### Fase 2: Backend API (Minggu 2)
1. ✅ Implementasi Product API
2. ✅ Implementasi Order API
3. ✅ Implementasi Cart functionality
4. ✅ Setup admin routes dan middleware

### Fase 3: Frontend Development (Minggu 3)
1. ✅ Buat layout dan komponen Bootstrap
2. ✅ Implementasi halaman produk
3. ✅ Implementasi keranjang belanja
4. ✅ Implementasi checkout process

### Fase 4: Admin Panel (Minggu 4)
1. ✅ Buat dashboard admin
2. ✅ Implementasi CRUD produk
3. ✅ Implementasi manajemen pesanan
4. ✅ Implementasi manajemen kategori

### Fase 5: Testing & Deployment (Minggu 5)
1. ✅ Testing functionality
2. ✅ Optimasi performa
3. ✅ Setup deployment ke platform yang dipilih
4. ✅ Domain dan SSL setup

## 📝 Catatan Penting

1. **Security**: Pastikan semua input divalidasi dan menggunakan CSRF protection
2. **Performance**: Implementasi caching untuk produk dan kategori
3. **SEO**: Gunakan slug untuk URL yang SEO-friendly
4. **Responsive**: Pastikan semua halaman responsive di semua device
5. **Error Handling**: Implementasi error handling yang baik untuk user experience

Rencana ini memberikan roadmap yang jelas untuk membangun e-commerce "Serba Ada" yang lengkap dan siap production. Setiap fase dapat dikembangkan secara bertahap dengan testing yang memadai.
