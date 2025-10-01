<?php $__env->startSection('title', 'Semua Produk - Serba Ada'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo e(route('home')); ?>">Beranda</a></li>
            <li class="breadcrumb-item active" aria-current="page">Semua Produk</li>
        </ol>
    </nav>

    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <h1 class="fw-bold mb-2">Semua Produk</h1>
            <p class="text-muted mb-0">Temukan produk terbaik dengan harga terbaik</p>
        </div>
        <div class="col-lg-4 text-end">
            <div class="view-options">
                <div class="btn-group" role="group">
                    <button type="button" class="btn btn-outline-primary active" id="gridView">
                        <i class="uil uil-grid"></i>
                    </button>
                    <button type="button" class="btn btn-outline-primary" id="listView">
                        <i class="uil uil-list-ul"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Sidebar Filters -->
        <div class="col-lg-3">
            <div class="filter-sidebar">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 py-3">
                        <h5 class="mb-0 fw-semibold">
                            <i class="uil uil-filter me-2"></i>Filter Produk
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <form method="GET" action="<?php echo e(route('products.index')); ?>" id="filterForm">
                            <!-- Search -->
                            <div class="p-3 border-bottom">
                                <label for="search" class="form-label fw-semibold">Cari Produk</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="search" name="search" 
                                           value="<?php echo e(request('search')); ?>" placeholder="Masukkan nama produk...">
                                    <button class="btn btn-outline-primary" type="submit">
                                        <i class="uil uil-search"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Category Filter -->
                            <div class="p-3 border-bottom">
                                <label class="form-label fw-semibold">Kategori</label>
                                <div class="category-filters">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" name="category" value="" 
                                               id="category_all" <?php echo e(!request('category') ? 'checked' : ''); ?>>
                                        <label class="form-check-label" for="category_all">
                                            Semua Kategori
                                        </label>
                                    </div>
                                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" name="category" value="<?php echo e($category->id); ?>" 
                                               id="category_<?php echo e($category->id); ?>" <?php echo e(request('category') == $category->id ? 'checked' : ''); ?>>
                                        <label class="form-check-label" for="category_<?php echo e($category->id); ?>">
                                            <?php echo e($category->name); ?> (<?php echo e($category->products->count()); ?>)
                                        </label>
                                    </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                            
                            <!-- Price Range -->
                            <div class="p-3 border-bottom">
                                <label class="form-label fw-semibold">Rentang Harga</label>
                                <div class="price-range">
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <input type="number" class="form-control form-control-sm" 
                                                   name="min_price" placeholder="Min" value="<?php echo e(request('min_price')); ?>">
                                        </div>
                                        <div class="col-6">
                                            <input type="number" class="form-control form-control-sm" 
                                                   name="max_price" placeholder="Max" value="<?php echo e(request('max_price')); ?>">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Sort Options -->
                            <div class="p-3">
                                <label class="form-label fw-semibold">Urutkan Berdasarkan</label>
                                <select class="form-select form-select-sm" name="sort_by">
                                    <option value="created_at" <?php echo e(request('sort_by') == 'created_at' ? 'selected' : ''); ?>>
                                        Terbaru
                                    </option>
                                    <option value="name" <?php echo e(request('sort_by') == 'name' ? 'selected' : ''); ?>>
                                        Nama A-Z
                                    </option>
                                    <option value="price" <?php echo e(request('sort_by') == 'price' ? 'selected' : ''); ?>>
                                        Harga Terendah
                                    </option>
                                </select>
                            </div>
                            
                            <!-- Filter Actions -->
                            <div class="p-3 bg-light">
                                <button type="submit" class="btn btn-primary btn-sm w-100 mb-2">
                                    <i class="uil uil-search me-1"></i>Terapkan Filter
                                </button>
                                <a href="<?php echo e(route('products.index')); ?>" class="btn btn-outline-secondary btn-sm w-100">
                                    <i class="uil uil-times me-1"></i>Reset Filter
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Content -->
        <div class="col-lg-9">

            <!-- Results Header -->
            <div class="products-header mb-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="results-info">
                        <h6 class="mb-0 fw-semibold">
                            <?php if(request()->hasAny(['search', 'category', 'min_price', 'max_price'])): ?>
                                Menampilkan <?php echo e($products->count()); ?> dari <?php echo e($products->total()); ?> produk
                                <?php if(request('search')): ?>
                                    untuk "<span style="color: var(--primary-color);"><?php echo e(request('search')); ?></span>"
                                <?php endif; ?>
                            <?php else: ?>
                                Semua Produk (<?php echo e($products->total()); ?>)
                            <?php endif; ?>
                        </h6>
                    </div>
                    <div class="sort-options">
                        <select class="form-select form-select-sm" style="width: auto;" onchange="this.form.submit()">
                            <option value="created_at" <?php echo e(request('sort_by') == 'created_at' ? 'selected' : ''); ?>>
                                Terbaru
                            </option>
                            <option value="name" <?php echo e(request('sort_by') == 'name' ? 'selected' : ''); ?>>
                                Nama A-Z
                            </option>
                            <option value="price" <?php echo e(request('sort_by') == 'price' ? 'selected' : ''); ?>>
                                Harga Terendah
                            </option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <?php if($products->count() > 0): ?>
                <div class="products-grid" id="productsGrid">
                    <div class="row g-4">
                        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-lg-4 col-md-6">
                                <?php echo $__env->make('components.product-card', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <!-- Pagination -->
                <div class="pagination-wrapper mt-5">
                    <nav aria-label="Product pagination">
                        <?php echo e($products->appends(request()->query())->links()); ?>

                    </nav>
                </div>
            <?php else: ?>
                <!-- No Products Found -->
                <div class="no-products text-center py-5">
                    <div class="no-products-icon mb-4">
                        <i class="uil uil-search fs-1 text-muted"></i>
                    </div>
                    <h4 class="fw-semibold mb-3">Tidak Ada Produk Ditemukan</h4>
                    <p class="text-muted mb-4">
                        <?php if(request('search')): ?>
                            Tidak ada produk yang cocok dengan pencarian "<strong><?php echo e(request('search')); ?></strong>".
                        <?php elseif(request('category')): ?>
                            Tidak ada produk dalam kategori yang dipilih.
                        <?php else: ?>
                            Belum ada produk yang tersedia.
                        <?php endif; ?>
                    </p>
                    <div class="no-products-actions">
                        <a href="<?php echo e(route('products.index')); ?>" class="btn btn-primary me-2">
                            <i class="uil uil-grid me-1"></i>Lihat Semua Produk
                        </a>
                        <a href="<?php echo e(route('home')); ?>" class="btn btn-outline-primary">
                            <i class="uil uil-home me-1"></i>Kembali ke Beranda
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
$(document).ready(function() {
    // Auto-submit form when filter changes
    $('input[name="category"]').change(function() {
        $('#filterForm').submit();
    });
    
    // View toggle functionality
    $('#gridView').click(function() {
        $(this).addClass('active');
        $('#listView').removeClass('active');
        $('#productsGrid').removeClass('list-view').addClass('grid-view');
    });
    
    $('#listView').click(function() {
        $(this).addClass('active');
        $('#gridView').removeClass('active');
        $('#productsGrid').removeClass('grid-view').addClass('list-view');
    });
    
    // Price range validation
    $('input[name="min_price"], input[name="max_price"]').on('input', function() {
        const minPrice = parseFloat($('input[name="min_price"]').val()) || 0;
        const maxPrice = parseFloat($('input[name="max_price"]').val()) || Infinity;
        
        if (minPrice > maxPrice && maxPrice !== Infinity) {
            $(this).addClass('is-invalid');
        } else {
            $(this).removeClass('is-invalid');
        }
    });
    
    // Search with debounce
    let searchTimeout;
    $('#search').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(function() {
            $('#filterForm').submit();
        }, 500);
    });
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/app/resources/views/products/index.blade.php ENDPATH**/ ?>