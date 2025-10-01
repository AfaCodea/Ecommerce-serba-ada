<?php $__env->startSection('title', 'Serba Ada - E-commerce Terlengkap'); ?>

<?php $__env->startSection('content'); ?>
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Selamat Datang di Serba Ada</h1>
                <p class="lead mb-4">Temukan produk berkualitas dengan harga terbaik. Dari elektronik hingga fashion, semua ada di sini!</p>
                <div class="d-flex gap-3">
                    <a href="<?php echo e(route('products.index')); ?>" class="btn btn-light btn-lg px-4">
                        <i class="uil uil-shopping-bag me-2"></i>Mulai Belanja
                    </a>
                    <a href="#categories" class="btn btn-outline-light btn-lg px-4">
                        <i class="uil uil-grid me-2"></i>Lihat Kategori
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <img src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=600&h=400&fit=crop" 
                     alt="Shopping" class="img-fluid rounded-3 shadow">
            </div>
        </div>
    </div>
</section>

<!-- Promo Banners -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                             style="width: 60px; height: 60px; background-color: var(--warning-color);">
                            <i class="uil uil-truck text-white fs-4"></i>
                        </div>
                        <h5 class="card-title">Gratis Ongkir</h5>
                        <p class="card-text text-muted">Untuk pembelian di atas Rp 100.000</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                             style="width: 60px; height: 60px; background-color: var(--success-color);">
                            <i class="uil uil-shield-check text-white fs-4"></i>
                        </div>
                        <h5 class="card-title">Garansi Produk</h5>
                        <p class="card-text text-muted">Semua produk bergaransi resmi</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                             style="width: 60px; height: 60px; background-color: var(--primary-color);">
                            <i class="uil uil-headphones text-white fs-4"></i>
                        </div>
                        <h5 class="card-title">Bantuan 24/7</h5>
                        <p class="card-text text-muted">Customer service siap membantu</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section id="categories" class="py-5">
    <div class="container">
        <div class="section-title">
            <h2>Kategori Produk</h2>
            <p>Temukan produk yang Anda cari berdasarkan kategori</p>
        </div>
        
        <div class="row g-4">
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-lg-3 col-md-6">
                <div class="category-card">
                    <div class="category-icon">
                        <?php switch($category->id):
                            case (1): ?>
                                <i class="uil uil-laptop"></i>
                                <?php break; ?>
                            <?php case (2): ?>
                                <i class="uil uil-tshirt"></i>
                                <?php break; ?>
                            <?php case (3): ?>
                                <i class="uil uil-home"></i>
                                <?php break; ?>
                            <?php case (4): ?>
                                <i class="uil uil-dumbbell"></i>
                                <?php break; ?>
                            <?php default: ?>
                                <i class="uil uil-package"></i>
                        <?php endswitch; ?>
                    </div>
                    <h5><?php echo e($category->name); ?></h5>
                    <p class="text-muted"><?php echo e($category->products->count()); ?> produk</p>
                    <a href="<?php echo e(route('products.index', ['category' => $category->id])); ?>" 
                       class="btn btn-outline-primary">Lihat Produk</a>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8">
                <h2 class="fw-bold mb-3">Produk Terlaris</h2>
                <p class="text-muted">Produk pilihan yang paling diminati pelanggan</p>
            </div>
            <div class="col-lg-4 text-end">
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-outline-primary active" data-filter="all">Semua</button>
                    <button type="button" class="btn btn-outline-primary" data-filter="new">Terbaru</button>
                    <button type="button" class="btn btn-outline-primary" data-filter="sale">Diskon</button>
                </div>
            </div>
        </div>
        
        <div class="row g-4">
            <?php $__currentLoopData = $featuredProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-lg-3 col-md-6">
                <?php echo $__env->make('components.product-card', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        
        <div class="text-center mt-5">
            <a href="<?php echo e(route('products.index')); ?>" class="btn btn-primary btn-lg px-5">
                <i class="uil uil-shopping-bag me-2"></i>Lihat Semua Produk
            </a>
        </div>
    </div>
</section>

<!-- Testimonials Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row mb-5">
            <div class="col-lg-8 mx-auto text-center">
                <h2 class="fw-bold mb-3">Apa Kata Pelanggan Kami</h2>
                <p class="text-muted">Testimoni dari pelanggan yang puas dengan layanan kami</p>
            </div>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card bg-white p-4 rounded-3 shadow-sm h-100">
                    <div class="testimonial-header d-flex align-items-center mb-3">
                        <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?w=60&h=60&fit=crop&crop=face" 
                             class="rounded-circle me-3" width="50" height="50" alt="Customer">
                        <div>
                            <h6 class="mb-0 fw-semibold">Sarah M.</h6>
                            <small class="text-muted">Jakarta</small>
                        </div>
                    </div>
                    <div class="testimonial-rating mb-3">
                        <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                        <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                        <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                        <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                        <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                    </div>
                    <p class="text-muted mb-0">"Barang sampai dengan cepat dan sesuai dengan yang dipesan. Packaging juga rapi. Recommended!"</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card bg-white p-4 rounded-3 shadow-sm h-100">
                    <div class="testimonial-header d-flex align-items-center mb-3">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=60&h=60&fit=crop&crop=face" 
                             class="rounded-circle me-3" width="50" height="50" alt="Customer">
                        <div>
                            <h6 class="mb-0 fw-semibold">Ahmad R.</h6>
                            <small class="text-muted">Bandung</small>
                        </div>
                    </div>
                    <div class="testimonial-rating mb-3">
                        <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                        <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                        <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                        <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                        <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                    </div>
                    <p class="text-muted mb-0">"Harga kompetitif dan kualitas produk bagus. Customer service responsif juga. Will order again!"</p>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="testimonial-card bg-white p-4 rounded-3 shadow-sm h-100">
                    <div class="testimonial-header d-flex align-items-center mb-3">
                        <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=60&h=60&fit=crop&crop=face" 
                             class="rounded-circle me-3" width="50" height="50" alt="Customer">
                        <div>
                            <h6 class="mb-0 fw-semibold">Lisa K.</h6>
                            <small class="text-muted">Surabaya</small>
                        </div>
                    </div>
                    <div class="testimonial-rating mb-3">
                        <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                        <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                        <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                        <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                        <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                    </div>
                    <p class="text-muted mb-0">"Pengalaman belanja yang menyenangkan. Produk original dan harga terjangkau. Terima kasih!"</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Newsletter Section -->
<section class="py-5" style="background: linear-gradient(135deg, #ff6b6b, #4ecdc4);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="newsletter-content text-white">
                    <h3 class="fw-bold mb-3">Dapatkan Penawaran Eksklusif!</h3>
                    <p class="mb-4 opacity-75">Berlangganan newsletter kami dan dapatkan diskon hingga 20% untuk pembelian pertama Anda</p>
                    <div class="newsletter-benefits">
                        <div class="d-flex align-items-center mb-2">
                            <i class="uil uil-check-circle me-2"></i>
                            <small>Update produk terbaru</small>
                        </div>
                        <div class="d-flex align-items-center mb-2">
                            <i class="uil uil-check-circle me-2"></i>
                            <small>Penawaran khusus member</small>
                        </div>
                        <div class="d-flex align-items-center">
                            <i class="uil uil-check-circle me-2"></i>
                            <small>Tips belanja hemat</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="newsletter-form bg-white p-4 rounded-3 shadow">
                    <h5 class="mb-3" style="color: var(--dark-color);">Berlangganan Sekarang</h5>
                    <form class="newsletter-form-element">
                        <div class="mb-3">
                            <input type="email" class="form-control form-control-lg" 
                                   placeholder="Masukkan alamat email Anda" required>
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="agreeTerms" required>
                                <label class="form-check-label small" for="agreeTerms">
                                    Saya setuju dengan <a href="#" style="color: var(--primary-color);">syarat dan ketentuan</a>
                                </label>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="uil uil-envelope me-2"></i>Berlangganan Newsletter
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer CTA -->
<section class="py-4 text-white" style="background-color: var(--dark-color);">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <div class="d-flex align-items-center">
                    <i class="uil uil-mobile-android fs-3 me-3" style="color: var(--primary-color);"></i>
                    <div>
                        <h6 class="mb-1 fw-bold">Download Aplikasi Mobile</h6>
                        <p class="mb-0 small opacity-75">Belanja lebih mudah dengan aplikasi mobile kami</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 text-end">
                <div class="d-flex gap-2 justify-content-end">
                    <a href="#" class="btn btn-outline-light btn-sm">
                        <i class="uil uil-google-play me-1"></i>Google Play
                    </a>
                    <a href="#" class="btn btn-outline-light btn-sm">
                        <i class="uil uil-apple me-1"></i>App Store
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
$(document).ready(function() {
    // Smooth scrolling for anchor links
    $('a[href^="#"]').on('click', function(event) {
        var target = $(this.getAttribute('href'));
        if( target.length ) {
            event.preventDefault();
            $('html, body').stop().animate({
                scrollTop: target.offset().top - 100
            }, 1000);
        }
    });
    
    // Newsletter form
    $('form').on('submit', function(e) {
        e.preventDefault();
        alert('Terima kasih! Anda telah berlangganan newsletter kami.');
        this.reset();
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/app/resources/views/home.blade.php ENDPATH**/ ?>