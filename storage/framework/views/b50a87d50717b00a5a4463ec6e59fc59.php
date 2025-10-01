<?php $__env->startSection('title', 'Pesanan Saya - Serba Ada'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <h2 class="mb-4">
        <i class="fas fa-shopping-bag"></i> Pesanan Saya
    </h2>
    
    <?php if($orders->count() > 0): ?>
        <div class="row">
            <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-12 mb-4">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">
                                    <strong><?php echo e($order->order_number); ?></strong>
                                </h6>
                                <small class="text-muted">
                                    <?php echo e($order->created_at->format('d F Y, H:i')); ?>

                                </small>
                            </div>
                            <div>
                                <span class="badge bg-<?php echo e($order->status_badge); ?> fs-6">
                                    <?php echo e(ucfirst($order->status)); ?>

                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <h6>Produk:</h6>
                                    <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span><?php echo e($item->product->name); ?> x<?php echo e($item->quantity); ?></span>
                                            <span><?php echo e($item->formatted_total); ?></span>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                                <div class="col-md-4 text-md-end">
                                    <h6>Total: <?php echo e($order->formatted_total); ?></h6>
                                    <p class="text-muted mb-0">
                                        <small><?php echo e($order->payment_method ? ucfirst($order->payment_method) : 'Belum dipilih'); ?></small>
                                    </p>
                                </div>
                            </div>
                            <div class="mt-3">
                                <a href="<?php echo e(route('orders.show', $order)); ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye"></i> Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            <?php echo e($orders->links()); ?>

        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-shopping-bag fa-3x text-muted mb-3"></i>
            <h4>Belum Ada Pesanan</h4>
            <p class="text-muted">Anda belum melakukan pembelian apapun.</p>
            <a href="<?php echo e(route('products.index')); ?>" class="btn btn-primary">
                <i class="fas fa-shopping-bag"></i> Mulai Belanja
            </a>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/app/resources/views/orders/index.blade.php ENDPATH**/ ?>