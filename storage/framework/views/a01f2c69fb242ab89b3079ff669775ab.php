<?php $__env->startSection('title', $product->name . ' - Serba Ada'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <!-- Breadcrumb -->
    <?php if (isset($component)) { $__componentOriginale19f62b34dfe0bfdf95075badcb45bc2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.breadcrumb','data' => ['items' => [
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Produk', 'url' => route('products.index')],
        ['label' => $product->category->name, 'url' => route('products.index', ['category' => $product->category_id])],
        ['label' => $product->name, 'url' => '#']
    ]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('breadcrumb'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['items' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Produk', 'url' => route('products.index')],
        ['label' => $product->category->name, 'url' => route('products.index', ['category' => $product->category_id])],
        ['label' => $product->name, 'url' => '#']
    ])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2)): ?>
<?php $attributes = $__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2; ?>
<?php unset($__attributesOriginale19f62b34dfe0bfdf95075badcb45bc2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginale19f62b34dfe0bfdf95075badcb45bc2)): ?>
<?php $component = $__componentOriginale19f62b34dfe0bfdf95075badcb45bc2; ?>
<?php unset($__componentOriginale19f62b34dfe0bfdf95075badcb45bc2); ?>
<?php endif; ?>

    <div class="row">
        <!-- Product Images -->
        <div class="col-lg-6 mb-4">
            <div class="product-gallery">
                <!-- Main Image -->
                <div class="main-image mb-3">
                    <div class="image-container position-relative">
                        <?php if($product->images->count() > 0): ?>
                            <img id="mainImage" src="<?php echo e($product->images->first()->image_path); ?>" 
                                 class="img-fluid rounded-3 shadow" alt="<?php echo e($product->name); ?>" 
                                 style="width: 100%; height: 500px; object-fit: cover;">
                        <?php else: ?>
                            <img id="mainImage" src="https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=600&h=500&fit=crop" 
                                 class="img-fluid rounded-3 shadow" alt="<?php echo e($product->name); ?>" 
                                 style="width: 100%; height: 500px; object-fit: cover;">
                        <?php endif; ?>
                        
                        <!-- Image Badges -->
                        <div class="image-badges position-absolute top-0 start-0 p-3">
                            <?php if($product->created_at->diffInDays() < 30): ?>
                                <span class="badge mb-2 d-block" style="background-color: var(--success-color); color: white;">
                                    <i class="uil uil-star me-1"></i>Baru
                                </span>
                            <?php endif; ?>
                            <?php if($product->stock_quantity < 10 && $product->stock_quantity > 0): ?>
                                <span class="badge mb-2 d-block" style="background-color: var(--warning-color); color: white;">
                                    <i class="uil uil-exclamation-triangle me-1"></i>Stok Terbatas
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Zoom Button -->
                        <button class="btn btn-light btn-sm position-absolute top-0 end-0 m-3" 
                                onclick="openImageModal()" title="Zoom">
                            <i class="uil uil-expand-arrows"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Thumbnail Images -->
                <?php if($product->images->count() > 1): ?>
                    <div class="thumbnail-images">
                        <div class="row g-2">
                            <?php $__currentLoopData = $product->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="col-3">
                                    <img src="<?php echo e($image->image_path); ?>" 
                                         class="img-fluid rounded thumbnail-image <?php echo e($index === 0 ? 'active' : ''); ?>" 
                                         alt="<?php echo e($product->name); ?>" 
                                         style="height: 80px; object-fit: cover; cursor: pointer;"
                                         onclick="changeMainImage('<?php echo e($image->image_path); ?>', this)">
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Product Info -->
        <div class="col-lg-6">
            <div class="product-info">
                <!-- Product Header -->
                <div class="product-header mb-4">
                    <div class="product-category mb-2">
                        <span class="badge px-3 py-2" style="background-color: var(--primary-color); color: white;">
                            <i class="uil uil-tag me-1"></i><?php echo e($product->category->name); ?>

                        </span>
                    </div>
                    <h1 class="product-title fw-bold mb-3"><?php echo e($product->name); ?></h1>
                    
                    <!-- Rating -->
                    <div class="product-rating mb-3">
                        <div class="d-flex align-items-center">
                            <div class="rating-stars me-2">
                                <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                                <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                                <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                                <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                                <i class="uil uil-star text-muted"></i>
                            </div>
                            <span class="rating-text text-muted">(4.2) • 128 ulasan</span>
                        </div>
                    </div>
                </div>
                
                <!-- Price Section -->
                <div class="price-section mb-4">
                    <div class="d-flex align-items-center mb-2">
                        <h2 class="current-price fw-bold mb-0 me-3" style="color: var(--primary-color);"><?php echo e($product->formatted_price); ?></h2>
                        <?php if($product->price > 1000000): ?>
                            <span class="old-price text-muted text-decoration-line-through me-2">Rp 2.500.000</span>
                            <span class="discount-badge px-2 py-1 rounded-pill small" style="background-color: var(--error-color); color: white;">-20%</span>
                        <?php endif; ?>
                    </div>
                    <p class="price-info text-muted small mb-0">
                        <i class="uil uil-info-circle me-1"></i>Harga sudah termasuk PPN
                    </p>
                </div>
                
                <!-- Stock Status -->
                <div class="stock-status mb-4">
                    <div class="d-flex align-items-center">
                        <i class="uil uil-package me-2" style="color: var(--success-color);"></i>
                        <span class="fw-semibold" style="color: <?php echo e($product->stock_quantity > 0 ? 'var(--success-color)' : 'var(--error-color)'); ?>;">
                            <?php if($product->stock_quantity > 0): ?>
                                <?php echo e($product->stock_quantity); ?> tersedia
                            <?php else: ?>
                                Stok habis
                            <?php endif; ?>
                        </span>
                        <?php if($product->stock_quantity > 0 && $product->stock_quantity < 10): ?>
                            <span class="badge ms-2" style="background-color: var(--warning-color); color: white;">Stok Terbatas</span>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Short Description -->
                <?php if($product->short_description): ?>
                    <div class="short-description mb-4">
                        <p class="text-muted"><?php echo e($product->short_description); ?></p>
                    </div>
                <?php endif; ?>

                <!-- Quantity & Add to Cart -->
                <div class="add-to-cart-section mb-4">
                    <?php if(auth()->guard()->check()): ?>
                        <?php if($product->isInStock()): ?>
                            <form method="POST" action="<?php echo e(route('cart.add')); ?>" id="addToCartForm">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="product_id" value="<?php echo e($product->id); ?>">
                                
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label for="quantity" class="form-label fw-semibold">Jumlah</label>
                                        <div class="quantity-input">
                                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="decreaseQuantity()">
                                                <i class="uil uil-minus"></i>
                                            </button>
                                            <input type="number" class="form-control text-center" id="quantity" name="quantity" 
                                                   value="1" min="1" max="<?php echo e($product->stock_quantity); ?>" readonly>
                                            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="increaseQuantity()">
                                                <i class="uil uil-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-8">
                                        <label class="form-label fw-semibold">&nbsp;</label>
                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-primary btn-lg">
                                                <i class="uil uil-shopping-cart me-2"></i>Tambah ke Keranjang
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        <?php else: ?>
                            <div class="out-of-stock">
                                <button class="btn btn-secondary btn-lg w-100" disabled>
                                    <i class="uil uil-times me-2"></i>Stok Habis
                                </button>
                                <p class="text-muted small mt-2 mb-0">
                                    <i class="uil uil-bell me-1"></i>Dapatkan notifikasi ketika stok tersedia
                                </p>
                            </div>
                        <?php endif; ?>
                    <?php else: ?>
                        <div class="login-required">
                            <a href="<?php echo e(route('login')); ?>" class="btn btn-primary btn-lg w-100">
                                <i class="uil uil-signin me-2"></i>Login untuk Membeli
                            </a>
                            <p class="text-muted small mt-2 mb-0">
                                <i class="uil uil-info-circle me-1"></i>Login untuk menambahkan produk ke keranjang
                            </p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Product Features -->
                <div class="product-features mb-4">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="feature-item d-flex align-items-center">
                                <i class="uil uil-truck me-2" style="color: var(--primary-color);"></i>
                                <span class="small">Gratis Ongkir</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="feature-item d-flex align-items-center">
                                <i class="uil uil-shield-check me-2" style="color: var(--success-color);"></i>
                                <span class="small">Garansi Resmi</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="feature-item d-flex align-items-center">
                                <i class="uil uil-undo me-2" style="color: var(--secondary-color);"></i>
                                <span class="small">Return 30 Hari</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="feature-item d-flex align-items-center">
                                <i class="uil uil-headphones me-2" style="color: var(--warning-color);"></i>
                                <span class="small">Support 24/7</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Product Details -->
                <div class="product-details">
                    <h6 class="fw-semibold mb-3">Detail Produk</h6>
                    <div class="row g-3">
                        <?php if($product->sku): ?>
                            <div class="col-6">
                                <div class="detail-item">
                                    <span class="detail-label">SKU</span>
                                    <span class="detail-value"><?php echo e($product->sku); ?></span>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if($product->weight): ?>
                            <div class="col-6">
                                <div class="detail-item">
                                    <span class="detail-label">Berat</span>
                                    <span class="detail-value"><?php echo e($product->weight); ?> kg</span>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if($product->dimensions): ?>
                            <div class="col-6">
                                <div class="detail-item">
                                    <span class="detail-label">Dimensi</span>
                                    <span class="detail-value"><?php echo e($product->dimensions); ?></span>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <div class="col-6">
                            <div class="detail-item">
                                <span class="detail-label">Kondisi</span>
                                <span class="detail-value">Baru</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Product Description & Reviews -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="product-tabs">
                <ul class="nav nav-tabs" id="productTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="description-tab" data-bs-toggle="tab" 
                                data-bs-target="#description" type="button" role="tab">
                            <i class="uil uil-file-text me-2"></i>Deskripsi
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="specifications-tab" data-bs-toggle="tab" 
                                data-bs-target="#specifications" type="button" role="tab">
                            <i class="uil uil-clipboard-notes me-2"></i>Spesifikasi
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" 
                                data-bs-target="#reviews" type="button" role="tab">
                            <i class="uil uil-star me-2"></i>Ulasan (128)
                        </button>
                    </li>
                </ul>
                
                <div class="tab-content" id="productTabsContent">
                    <!-- Description Tab -->
                    <div class="tab-pane fade show active" id="description" role="tabpanel">
                        <div class="tab-content-body p-4">
                            <?php if($product->description): ?>
                                <div class="product-description">
                                    <?php echo nl2br(e($product->description)); ?>

                                </div>
                            <?php else: ?>
                                <p class="text-muted">Deskripsi produk belum tersedia.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Specifications Tab -->
                    <div class="tab-pane fade" id="specifications" role="tabpanel">
                        <div class="tab-content-body p-4">
                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="spec-item">
                                        <span class="spec-label">Brand</span>
                                        <span class="spec-value">Serba Ada</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="spec-item">
                                        <span class="spec-label">Kategori</span>
                                        <span class="spec-value"><?php echo e($product->category->name); ?></span>
                                    </div>
                                </div>
                                <?php if($product->sku): ?>
                                <div class="col-md-6">
                                    <div class="spec-item">
                                        <span class="spec-label">SKU</span>
                                        <span class="spec-value"><?php echo e($product->sku); ?></span>
                                    </div>
                                </div>
                                <?php endif; ?>
                                <?php if($product->weight): ?>
                                <div class="col-md-6">
                                    <div class="spec-item">
                                        <span class="spec-label">Berat</span>
                                        <span class="spec-value"><?php echo e($product->weight); ?> kg</span>
                                    </div>
                                </div>
                                <?php endif; ?>
                                <?php if($product->dimensions): ?>
                                <div class="col-md-6">
                                    <div class="spec-item">
                                        <span class="spec-label">Dimensi</span>
                                        <span class="spec-value"><?php echo e($product->dimensions); ?></span>
                                    </div>
                                </div>
                                <?php endif; ?>
                                <div class="col-md-6">
                                    <div class="spec-item">
                                        <span class="spec-label">Kondisi</span>
                                        <span class="spec-value">Baru</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Reviews Tab -->
                    <div class="tab-pane fade" id="reviews" role="tabpanel">
                        <div class="tab-content-body p-4">
                            <div class="reviews-summary mb-4">
                                <div class="row align-items-center">
                                    <div class="col-md-4 text-center">
                                        <div class="overall-rating">
                                            <h2 class="fw-bold mb-1" style="color: var(--primary-color);">4.2</h2>
                                            <div class="rating-stars mb-2">
                                                <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                                                <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                                                <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                                                <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                                                <i class="uil uil-star text-muted"></i>
                                            </div>
                                            <p class="text-muted small mb-0">Berdasarkan 128 ulasan</p>
                                        </div>
                                    </div>
                                    <div class="col-md-8">
                                        <div class="rating-breakdown">
                                            <div class="rating-bar mb-2">
                                                <span class="rating-label">5 <i class="uil uil-star-fill" style="color: var(--warning-color);"></i></span>
                                                <div class="progress" style="height: 8px;">
                                                    <div class="progress-bar" style="width: 70%; background-color: var(--warning-color);"></div>
                                                </div>
                                                <span class="rating-count">89</span>
                                            </div>
                                            <div class="rating-bar mb-2">
                                                <span class="rating-label">4 <i class="uil uil-star-fill" style="color: var(--warning-color);"></i></span>
                                                <div class="progress" style="height: 8px;">
                                                    <div class="progress-bar" style="width: 20%; background-color: var(--warning-color);"></div>
                                                </div>
                                                <span class="rating-count">26</span>
                                            </div>
                                            <div class="rating-bar mb-2">
                                                <span class="rating-label">3 <i class="uil uil-star-fill" style="color: var(--warning-color);"></i></span>
                                                <div class="progress" style="height: 8px;">
                                                    <div class="progress-bar" style="width: 5%; background-color: var(--warning-color);"></div>
                                                </div>
                                                <span class="rating-count">8</span>
                                            </div>
                                            <div class="rating-bar mb-2">
                                                <span class="rating-label">2 <i class="uil uil-star-fill" style="color: var(--warning-color);"></i></span>
                                                <div class="progress" style="height: 8px;">
                                                    <div class="progress-bar" style="width: 3%; background-color: var(--warning-color);"></div>
                                                </div>
                                                <span class="rating-count">3</span>
                                            </div>
                                            <div class="rating-bar">
                                                <span class="rating-label">1 <i class="uil uil-star-fill" style="color: var(--warning-color);"></i></span>
                                                <div class="progress" style="height: 8px;">
                                                    <div class="progress-bar" style="width: 2%; background-color: var(--warning-color);"></div>
                                                </div>
                                                <span class="rating-count">2</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Sample Reviews -->
                            <div class="reviews-list">
                                <div class="review-item border-bottom pb-3 mb-3">
                                    <div class="d-flex align-items-start">
                                        <img src="https://images.unsplash.com/photo-1494790108755-2616b612b786?w=50&h=50&fit=crop&crop=face" 
                                             class="rounded-circle me-3" width="50" height="50" alt="Reviewer">
                                        <div class="review-content">
                                            <div class="review-header mb-2">
                                                <h6 class="mb-1 fw-semibold">Sarah M.</h6>
                                                <div class="review-rating">
                                                    <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                                                    <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                                                    <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                                                    <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                                                    <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                                                </div>
                                            </div>
                                            <p class="text-muted mb-2">"Produk sesuai dengan deskripsi, kualitas bagus dan pengiriman cepat. Recommended!"</p>
                                            <small class="text-muted">2 hari yang lalu</small>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="review-item border-bottom pb-3 mb-3">
                                    <div class="d-flex align-items-start">
                                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=50&h=50&fit=crop&crop=face" 
                                             class="rounded-circle me-3" width="50" height="50" alt="Reviewer">
                                        <div class="review-content">
                                            <div class="review-header mb-2">
                                                <h6 class="mb-1 fw-semibold">Ahmad R.</h6>
                                                <div class="review-rating">
                                                    <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                                                    <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                                                    <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                                                    <i class="uil uil-star-fill" style="color: var(--warning-color);"></i>
                                                    <i class="uil uil-star text-muted"></i>
                                                </div>
                                            </div>
                                            <p class="text-muted mb-2">"Harga terjangkau dengan kualitas yang memuaskan. Packaging juga rapi."</p>
                                            <small class="text-muted">1 minggu yang lalu</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Products -->
    <?php if($relatedProducts->count() > 0): ?>
        <div class="row mt-5">
            <div class="col-12">
                <div class="related-products">
                    <div class="section-header mb-4">
                        <h3 class="fw-bold mb-2">Produk Terkait</h3>
                        <p class="text-muted mb-0">Produk lain yang mungkin Anda sukai</p>
                    </div>
                    
                    <div class="row g-4">
                        <?php $__currentLoopData = $relatedProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $relatedProduct): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-lg-3 col-md-6">
                                <?php echo $__env->make('components.product-card', ['product' => $relatedProduct], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Image Modal -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?php echo e($product->name); ?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" class="img-fluid" alt="<?php echo e($product->name); ?>">
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function changeMainImage(imageSrc, element) {
    document.getElementById('mainImage').src = imageSrc;
    
    // Update active thumbnail
    document.querySelectorAll('.thumbnail-image').forEach(img => img.classList.remove('active'));
    element.classList.add('active');
}

function openImageModal() {
    const mainImage = document.getElementById('mainImage').src;
    document.getElementById('modalImage').src = mainImage;
    new bootstrap.Modal(document.getElementById('imageModal')).show();
}

function increaseQuantity() {
    const quantityInput = document.getElementById('quantity');
    const maxQuantity = parseInt(quantityInput.getAttribute('max'));
    const currentValue = parseInt(quantityInput.value);
    
    if (currentValue < maxQuantity) {
        quantityInput.value = currentValue + 1;
    }
}

function decreaseQuantity() {
    const quantityInput = document.getElementById('quantity');
    const currentValue = parseInt(quantityInput.value);
    
    if (currentValue > 1) {
        quantityInput.value = currentValue - 1;
    }
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/app/resources/views/products/show.blade.php ENDPATH**/ ?>