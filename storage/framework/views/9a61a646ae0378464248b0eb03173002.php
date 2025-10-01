<?php $__env->startSection('title', 'Keranjang Belanja - Serba Ada'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <h2 class="mb-4">
        <i class="fas fa-shopping-cart"></i> Keranjang Belanja
    </h2>
    
    <?php if($cartItems->count() > 0): ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="row align-items-center mb-3 pb-3 border-bottom">
                                <div class="col-md-2">
                                    <img src="<?php echo e($item->product->primaryImage?->image_path ?? '/images/no-image.jpg'); ?>" 
                                         class="img-fluid rounded" alt="<?php echo e($item->product->name); ?>"
                                         style="height: 80px; object-fit: cover;">
                                </div>
                                
                                <div class="col-md-4">
                                    <h6 class="mb-1"><?php echo e($item->product->name); ?></h6>
                                    <small class="text-muted"><?php echo e($item->product->category->name); ?></small>
                                </div>
                                
                                <div class="col-md-2">
                                    <span class="fw-bold"><?php echo e($item->product->formatted_price); ?></span>
                                </div>
                                
                                <div class="col-md-2">
                                    <form method="POST" action="<?php echo e(route('cart.update', $item)); ?>" class="d-inline">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('PUT'); ?>
                                        <input type="number" name="quantity" value="<?php echo e($item->quantity); ?>" 
                                               min="1" max="<?php echo e($item->product->stock_quantity); ?>" 
                                               class="form-control form-control-sm" 
                                               onchange="this.form.submit()">
                                    </form>
                                </div>
                                
                                <div class="col-md-1">
                                    <span class="fw-bold"><?php echo e($item->formatted_total); ?></span>
                                </div>
                                
                                <div class="col-md-1">
                                    <form method="POST" action="<?php echo e(route('cart.remove', $item)); ?>" 
                                          onsubmit="return confirm('Hapus produk dari keranjang?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        
                        <div class="row">
                            <div class="col-12 text-end">
                                <a href="<?php echo e(route('products.index')); ?>" class="btn btn-outline-primary">
                                    <i class="fas fa-plus"></i> Lanjut Belanja
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-receipt"></i> Ringkasan Pesanan
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span>Rp <?php echo e(number_format($subtotal, 0, ',', '.')); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Ongkir:</span>
                            <span>Rp 15.000</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total:</strong>
                            <strong>Rp <?php echo e(number_format($subtotal + 15000, 0, ',', '.')); ?></strong>
                        </div>
                        
                        <a href="<?php echo e(route('checkout')); ?>" class="btn btn-primary w-100 mb-2">
                            <i class="fas fa-credit-card"></i> Checkout
                        </a>
                        
                        <small class="text-muted d-block text-center">
                            <i class="fas fa-shield-alt"></i> Pembayaran aman dan terjamin
                        </small>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
            <h4>Keranjang Anda Kosong</h4>
            <p class="text-muted">Silakan tambahkan produk ke keranjang terlebih dahulu.</p>
            <a href="<?php echo e(route('products.index')); ?>" class="btn btn-primary">
                <i class="fas fa-shopping-bag"></i> Mulai Belanja
            </a>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/app/resources/views/cart/index.blade.php ENDPATH**/ ?>