# ⚡ Panduan Optimasi Serba Ada E-commerce

## 🚀 Performance Optimization

### 1. Database Optimization

#### Indexing
```sql
-- Tambahkan index untuk query yang sering digunakan
ALTER TABLE products ADD INDEX idx_category_active (category_id, is_active);
ALTER TABLE products ADD INDEX idx_name_search (name);
ALTER TABLE orders ADD INDEX idx_user_created (user_id, created_at);
ALTER TABLE order_items ADD INDEX idx_order_product (order_id, product_id);
```

#### Query Optimization
```php
// Gunakan eager loading untuk menghindari N+1 problem
$products = Product::with(['category', 'primaryImage'])
    ->where('is_active', true)
    ->paginate(12);

// Gunakan select specific columns
$products = Product::select(['id', 'name', 'price', 'category_id'])
    ->with('category:id,name')
    ->get();
```

#### Database Configuration
```env
# Optimize MySQL settings
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=serba_ada
DB_USERNAME=root
DB_PASSWORD=your_password

# Connection pooling
DB_POOL_SIZE=10
DB_TIMEOUT=30
```

### 2. Caching Strategy

#### Application Cache
```php
// Cache frequently accessed data
Cache::remember('categories', 3600, function () {
    return Category::where('is_active', true)->get();
});

Cache::remember('featured_products', 1800, function () {
    return Product::with('primaryImage')
        ->where('is_active', true)
        ->limit(8)
        ->get();
});
```

#### Redis Configuration
```env
# Redis cache
CACHE_DRIVER=redis
SESSION_DRIVER=redis
QUEUE_CONNECTION=redis

REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
```

#### Cache Tags
```php
// Use cache tags for better management
Cache::tags(['products', 'categories'])->flush();
```

### 3. Frontend Optimization

#### Asset Optimization
```bash
# Minify CSS and JS
npm run production

# Optimize images
npm install imagemin imagemin-webp imagemin-mozjpeg imagemin-pngquant
```

#### Lazy Loading
```html
<!-- Lazy load images -->
<img src="placeholder.jpg" data-src="actual-image.jpg" class="lazy-load" alt="Product">

<script>
// Lazy loading implementation
const images = document.querySelectorAll('.lazy-load');
const imageObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const img = entry.target;
            img.src = img.dataset.src;
            img.classList.remove('lazy-load');
            observer.unobserve(img);
        }
    });
});

images.forEach(img => imageObserver.observe(img));
</script>
```

#### CDN Integration
```html
<!-- Use CDN for external libraries -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
```

### 4. Image Optimization

#### Image Compression
```php
// Use Intervention Image for optimization
use Intervention\Image\Facades\Image;

public function optimizeImage($file, $width = 800, $height = 600)
{
    $image = Image::make($file);
    $image->resize($width, $height, function ($constraint) {
        $constraint->aspectRatio();
        $constraint->upsize();
    });
    
    $image->encode('jpg', 80); // 80% quality
    return $image;
}
```

#### WebP Support
```php
// Generate WebP images
public function generateWebP($originalPath)
{
    $webpPath = str_replace(['.jpg', '.png'], '.webp', $originalPath);
    
    $image = Image::make($originalPath);
    $image->encode('webp', 80);
    $image->save($webpPath);
    
    return $webpPath;
}
```

### 5. API Optimization

#### Response Compression
```php
// Enable gzip compression
public function handle($request, Closure $next)
{
    $response = $next($request);
    
    if ($request->wantsJson()) {
        $response->header('Content-Encoding', 'gzip');
    }
    
    return $response;
}
```

#### API Rate Limiting
```php
// Rate limiting for API
RateLimiter::for('api', function (Request $request) {
    return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
});
```

#### API Caching
```php
// Cache API responses
public function index(Request $request)
{
    $cacheKey = 'products_' . md5(serialize($request->all()));
    
    return Cache::remember($cacheKey, 300, function () use ($request) {
        return Product::with(['category', 'primaryImage'])
            ->where('is_active', true)
            ->paginate(12);
    });
}
```

## 🔧 Code Optimization

### 1. Laravel Optimization

#### Configuration Optimization
```bash
# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

#### Autoloader Optimization
```bash
# Optimize autoloader
composer install --optimize-autoloader --no-dev
```

#### Service Provider Optimization
```php
// Register only necessary service providers
protected $providers = [
    App\Providers\AppServiceProvider::class,
    App\Providers\AuthServiceProvider::class,
    App\Providers\RouteServiceProvider::class,
];
```

### 2. Database Optimization

#### Connection Pooling
```php
// Database connection pooling
'mysql' => [
    'driver' => 'mysql',
    'host' => env('DB_HOST', '127.0.0.1'),
    'port' => env('DB_PORT', '3306'),
    'database' => env('DB_DATABASE', 'forge'),
    'username' => env('DB_USERNAME', 'forge'),
    'password' => env('DB_PASSWORD', ''),
    'charset' => 'utf8mb4',
    'collation' => 'utf8mb4_unicode_ci',
    'prefix' => '',
    'strict' => true,
    'engine' => null,
    'options' => [
        PDO::ATTR_PERSISTENT => true,
        PDO::ATTR_TIMEOUT => 30,
    ],
],
```

#### Query Optimization
```php
// Use database transactions for bulk operations
DB::transaction(function () {
    foreach ($items as $item) {
        OrderItem::create($item);
    }
});

// Use chunk for large datasets
Product::chunk(100, function ($products) {
    foreach ($products as $product) {
        // Process product
    }
});
```

### 3. Memory Optimization

#### Memory Management
```php
// Clear memory after large operations
unset($largeArray);
gc_collect_cycles();

// Use generators for large datasets
function getProducts()
{
    foreach (Product::cursor() as $product) {
        yield $product;
    }
}
```

#### Session Optimization
```php
// Optimize session storage
SESSION_DRIVER=redis
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
```

## 📊 Monitoring & Analytics

### 1. Performance Monitoring

#### Laravel Telescope
```bash
# Install Telescope for debugging
composer require laravel/telescope --dev
php artisan telescope:install
php artisan migrate
```

#### Application Performance Monitoring
```php
// Custom performance monitoring
class PerformanceMonitor
{
    public static function start($name)
    {
        $start = microtime(true);
        app()->instance("timer.{$name}", $start);
    }
    
    public static function end($name)
    {
        $start = app("timer.{$name}");
        $duration = microtime(true) - $start;
        
        Log::info("Performance: {$name} took {$duration} seconds");
        
        return $duration;
    }
}
```

### 2. Error Monitoring

#### Sentry Integration
```bash
# Install Sentry
composer require sentry/sentry-laravel
```

```php
// Configure Sentry
Sentry\Laravel\Integration::handles($this);
```

#### Custom Error Handling
```php
// Custom error handler
public function register()
{
    $this->reportable(function (Throwable $e) {
        if (app()->bound('sentry')) {
            app('sentry')->captureException($e);
        }
    });
}
```

### 3. Analytics Integration

#### Google Analytics
```html
<!-- Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=GA_MEASUREMENT_ID"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'GA_MEASUREMENT_ID');
</script>
```

#### Custom Analytics
```php
// Track user actions
class AnalyticsService
{
    public static function track($event, $data = [])
    {
        // Send to analytics service
        Log::info("Analytics: {$event}", $data);
    }
}
```

## 🚀 Deployment Optimization

### 1. Server Configuration

#### Nginx Configuration
```nginx
# Nginx optimization
server {
    listen 80;
    server_name your-domain.com;
    root /path/to/public;
    index index.php;

    # Gzip compression
    gzip on;
    gzip_vary on;
    gzip_min_length 1024;
    gzip_types text/plain text/css application/json application/javascript text/xml application/xml application/xml+rss text/javascript;

    # Cache static files
    location ~* \.(jpg|jpeg|png|gif|ico|css|js)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }

    # PHP handling
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

#### PHP-FPM Configuration
```ini
; PHP-FPM optimization
pm = dynamic
pm.max_children = 50
pm.start_servers = 5
pm.min_spare_servers = 5
pm.max_spare_servers = 35
pm.max_requests = 1000
```

### 2. CDN Configuration

#### CloudFlare Setup
```php
// CloudFlare integration
class CloudFlareService
{
    public static function purgeCache($urls = [])
    {
        // Purge CloudFlare cache
        $client = new \GuzzleHttp\Client();
        $response = $client->post('https://api.cloudflare.com/client/v4/zones/ZONE_ID/purge_cache', [
            'headers' => [
                'Authorization' => 'Bearer API_TOKEN',
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'files' => $urls
            ]
        ]);
        
        return $response->getStatusCode() === 200;
    }
}
```

### 3. Database Optimization

#### MySQL Configuration
```ini
# MySQL optimization
[mysqld]
innodb_buffer_pool_size = 1G
innodb_log_file_size = 256M
innodb_flush_log_at_trx_commit = 2
innodb_flush_method = O_DIRECT
query_cache_size = 64M
query_cache_type = 1
max_connections = 200
```

#### Database Monitoring
```sql
-- Monitor slow queries
SHOW VARIABLES LIKE 'slow_query_log';
SET GLOBAL slow_query_log = 'ON';
SET GLOBAL long_query_time = 2;

-- Monitor query performance
EXPLAIN SELECT * FROM products WHERE category_id = 1 AND is_active = 1;
```

## 📈 Scalability

### 1. Horizontal Scaling

#### Load Balancer Configuration
```nginx
# Load balancer setup
upstream backend {
    server 127.0.0.1:8001;
    server 127.0.0.1:8002;
    server 127.0.0.1:8003;
}

server {
    listen 80;
    location / {
        proxy_pass http://backend;
    }
}
```

#### Database Replication
```php
// Read/Write database separation
'mysql' => [
    'read' => [
        'host' => ['192.168.1.1', '192.168.1.2'],
    ],
    'write' => [
        'host' => ['192.168.1.3'],
    ],
    'driver' => 'mysql',
    // ... other config
],
```

### 2. Microservices Architecture

#### API Gateway
```php
// API Gateway implementation
class ApiGateway
{
    public function route($request)
    {
        $service = $this->determineService($request);
        return $this->forwardRequest($service, $request);
    }
}
```

#### Service Separation
- **User Service**: Authentication, profiles
- **Product Service**: Product management
- **Order Service**: Order processing
- **Payment Service**: Payment processing
- **Notification Service**: Email, SMS

---

**Catatan**: Implementasi optimasi ini secara bertahap dan monitor performa setelah setiap perubahan. Pastikan untuk melakukan testing yang menyeluruh sebelum menerapkan optimasi di production.
