<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Serba Ada - E-commerce Terpercaya'); ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- IconScout Icons -->
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #ff6b6b;
            --primary-dark: #e55a5a;
            --primary-light: #ff8a8a;
            --secondary-color: #4ecdc4;
            --secondary-dark: #3bb5ad;
            --secondary-light: #6dd5cd;
            --accent-color: #f59e0b;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --error-color: #ef4444;
            --dark-color: #2c3e50;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
            --gray-400: #94a3b8;
            --gray-500: #64748b;
            --gray-600: #475569;
            --gray-700: #334155;
            --gray-800: #1e293b;
            --gray-900: #0f172a;
        }
        
        * {
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            color: var(--gray-700);
            background-color: var(--gray-50);
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            font-size: 14px;
            font-weight: 400;
        }
        
        main {
            flex: 1;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary-color) !important;
            text-decoration: none;
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid var(--gray-200);
            padding: 0.75rem 0;
        }
        
        .nav-link {
            font-weight: 500;
            color: var(--gray-600) !important;
            padding: 0.5rem 1rem !important;
            border-radius: 0.5rem;
            transition: all 0.2s ease;
        }
        
        .nav-link:hover {
            color: var(--primary-color) !important;
            background-color: var(--gray-100);
        }
        
        .dropdown-menu {
            border: 1px solid var(--gray-200);
            border-radius: 0.75rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            padding: 0.5rem;
        }
        
        .dropdown-item {
            border-radius: 0.5rem;
            padding: 0.5rem 0.75rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        
        .dropdown-item:hover {
            background-color: var(--gray-100);
            color: var(--primary-color);
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 80px 0;
        }
        
        .product-card {
            background: white;
            border: 1px solid var(--gray-200);
            border-radius: 1rem;
            overflow: hidden;
            transition: all 0.3s ease;
            position: relative;
        }
        
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            border-color: var(--primary-color);
        }
        
        .product-card img {
            height: 200px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .product-card:hover img {
            transform: scale(1.05);
        }
        
        .product-card .card-body {
            padding: 1.25rem;
        }
        
        .product-card .card-title {
            font-weight: 600;
            font-size: 1rem;
            color: var(--gray-800);
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }
        
        .product-card .card-text {
            font-size: 0.875rem;
            color: var(--gray-500);
            margin-bottom: 1rem;
            line-height: 1.5;
        }
        
        .price {
            color: var(--primary-color);
            font-weight: 700;
            font-size: 1.125rem;
        }
        
        .old-price {
            text-decoration: line-through;
            color: var(--gray-400);
            font-size: 0.875rem;
            font-weight: 500;
        }
        
        .btn {
            font-weight: 600;
            border-radius: 0.75rem;
            padding: 0.75rem 1.5rem;
            font-size: 0.875rem;
            transition: all 0.2s ease;
            border: none;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(255, 107, 107, 0.3);
        }
        
        .btn-outline-primary {
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
            background-color: transparent;
        }
        
        .btn-outline-primary:hover {
            background-color: var(--primary-color);
            color: white;
            transform: translateY(-1px);
        }
        
        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.8125rem;
        }
        
        .category-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            text-align: center;
            transition: transform 0.3s ease;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }
        
        .category-card:hover {
            transform: translateY(-5px);
        }
        
        .category-icon {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 15px;
        }
        
        .footer {
            background-color: var(--dark-color);
            color: white;
            padding: 50px 0 20px;
            margin-top: auto;
        }
        
        .footer h5 {
            color: var(--primary-color);
            margin-bottom: 20px;
        }
        
        .footer a {
            color: #bdc3c7;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .footer a:hover {
            color: var(--primary-color);
        }
        
        .badge-sale {
            background-color: var(--error-color);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            position: absolute;
            top: 0.75rem;
            left: 0.75rem;
            z-index: 2;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }
        
        .badge-new {
            background-color: var(--success-color);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 600;
            position: absolute;
            top: 0.75rem;
            right: 0.75rem;
            z-index: 2;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }
        
        .section-title h2 {
            color: var(--dark-color);
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .section-title p {
            color: #666;
            font-size: 1.1rem;
        }
        
        .navbar {
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .cart-badge {
            background-color: var(--primary-color);
            color: white;
            border-radius: 50%;
            padding: 2px 6px;
            font-size: 0.7rem;
            position: absolute;
            top: -5px;
            right: -5px;
        }
        
        .top-bar {
            background-color: var(--primary-color);
            color: white;
            padding: 8px 0;
            font-size: 0.9rem;
        }
        
        .top-bar a {
            color: white;
            text-decoration: none;
        }
        
        .top-bar a:hover {
            color: var(--primary-color);
        }
        
        .product-card:hover .position-absolute.top-0.end-0 {
            opacity: 1 !important;
        }
        
        /* Home Page Specific Styles */
        .min-vh-50 {
            min-height: 50vh;
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
        }
        
        .hero-image {
            position: relative;
        }
        
        .floating-card {
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .hero-stats h4 {
            font-size: 2rem;
            font-weight: 700;
        }
        
        .trust-card {
            transition: transform 0.3s ease;
        }
        
        .trust-card:hover {
            transform: translateY(-5px);
        }
        
        .trust-icon {
            transition: transform 0.3s ease;
        }
        
        .trust-card:hover .trust-icon {
            transform: scale(1.1);
        }
        
        .category-card {
            transition: all 0.3s ease;
            border: 1px solid var(--gray-200);
            border-radius: 1rem;
            padding: 1.5rem;
            background: white;
        }
        
        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border-color: var(--primary-color);
        }
        
        .category-overlay {
            background: rgba(255, 255, 255, 0.9);
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        
        .category-card:hover .category-overlay {
            opacity: 1;
        }
        
        .testimonial-card {
            transition: transform 0.3s ease;
        }
        
        .testimonial-card:hover {
            transform: translateY(-5px);
        }
        
        .newsletter-form {
            backdrop-filter: blur(10px);
        }
        
        .newsletter-benefits i {
            color: var(--success-color);
        }
        
        /* Products Page Specific Styles */
        .filter-sidebar .card {
            position: sticky;
            top: 100px;
        }
        
        .category-filters .form-check-label {
            font-size: 0.9rem;
            cursor: pointer;
        }
        
        .price-range input {
            border-radius: 0.375rem;
        }
        
        .products-header {
            background: white;
            padding: 1rem;
            border-radius: 0.5rem;
            border: 1px solid var(--gray-200);
        }
        
        .products-grid.grid-view .row .col-lg-4 {
            flex: 0 0 33.333333%;
            max-width: 33.333333%;
        }
        
        .products-grid.list-view .row {
            flex-direction: column;
        }
        
        .products-grid.list-view .row .col-lg-4 {
            flex: 0 0 100%;
            max-width: 100%;
            margin-bottom: 1rem;
        }
        
        .products-grid.list-view .product-card {
            display: flex;
            flex-direction: row;
            align-items: center;
        }
        
        .products-grid.list-view .product-card .card-img-top {
            width: 200px;
            height: 150px;
            object-fit: cover;
            flex-shrink: 0;
        }
        
        .products-grid.list-view .product-card .card-body {
            flex: 1;
            padding-left: 1rem;
        }
        
        .no-products {
            background: white;
            border-radius: 1rem;
            border: 1px solid var(--gray-200);
        }
        
        .no-products-icon {
            opacity: 0.5;
        }
        
        .pagination-wrapper {
            display: flex;
            justify-content: center;
        }
        
        .pagination .page-link {
            border-radius: 0.375rem;
            margin: 0 0.125rem;
            border: 1px solid var(--gray-300);
            color: var(--gray-600);
        }
        
        .pagination .page-link:hover {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
        }
        
        .pagination .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        /* Product Detail Page Specific Styles */
        .product-gallery .thumbnail-image {
            border: 2px solid transparent;
            transition: border-color 0.3s ease;
        }
        
        .product-gallery .thumbnail-image.active,
        .product-gallery .thumbnail-image:hover {
            border-color: var(--primary-color);
        }
        
        .product-info .quantity-input {
            display: flex;
            align-items: center;
            border: 1px solid var(--gray-300);
            border-radius: 0.375rem;
            overflow: hidden;
        }
        
        .product-info .quantity-input input {
            border: none;
            text-align: center;
            font-weight: 600;
        }
        
        .product-info .quantity-input button {
            border: none;
            background: var(--gray-100);
            padding: 0.5rem;
        }
        
        .product-info .quantity-input button:hover {
            background: var(--gray-200);
        }
        
        .product-tabs .nav-tabs {
            border-bottom: 2px solid var(--gray-200);
        }
        
        .product-tabs .nav-link {
            border: none;
            color: var(--gray-600);
            font-weight: 500;
            padding: 1rem 1.5rem;
        }
        
        .product-tabs .nav-link.active {
            color: var(--primary-color);
            border-bottom: 2px solid var(--primary-color);
            background: none;
        }
        
        .product-tabs .tab-content-body {
            background: white;
            border: 1px solid var(--gray-200);
            border-top: none;
            border-radius: 0 0 0.5rem 0.5rem;
        }
        
        .spec-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid var(--gray-100);
        }
        
        .spec-label {
            font-weight: 600;
            color: var(--gray-700);
        }
        
        .spec-value {
            color: var(--gray-600);
        }
        
        .rating-bar {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .rating-label {
            min-width: 60px;
            font-size: 0.875rem;
        }
        
        .rating-count {
            min-width: 30px;
            text-align: right;
            font-size: 0.875rem;
            color: var(--gray-600);
        }
        
        .review-item {
            transition: background-color 0.3s ease;
        }
        
        .review-item:hover {
            background-color: var(--gray-50);
            border-radius: 0.5rem;
            padding: 1rem;
            margin: -1rem;
        }
        
        .detail-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 0;
        }
        
        .detail-label {
            font-weight: 600;
            color: var(--gray-700);
            font-size: 0.9rem;
        }
        
        .detail-value {
            color: var(--gray-600);
            font-size: 0.9rem;
        }
        
        .feature-item {
            padding: 0.5rem 0;
        }
        
        .feature-item i {
            font-size: 1.1rem;
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <small class="text-gray-600">
                        <i class="uil uil-truck me-1"></i>Gratis ongkir untuk pembelian di atas Rp 100.000
                    </small>
                </div>
                <div class="col-md-4 text-end">
                    <small class="text-gray-600">
                        <i class="uil uil-phone me-1"></i>(021) 1234-5678
                        <i class="uil uil-envelope ms-3 me-1"></i>info@serbaada.com
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
        <div class="container">
            <a class="navbar-brand" href="<?php echo e(route('home')); ?>">
                <i class="uil uil-store me-2"></i>Serba Ada
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('home')); ?>">
                            <i class="uil uil-home-alt me-1"></i>Beranda
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="uil uil-grid me-1"></i>Kategori
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?php echo e(route('products.index', ['category' => 1])); ?>">
                                <i class="uil uil-laptop me-2"></i>Elektronik
                            </a></li>
                            <li><a class="dropdown-item" href="<?php echo e(route('products.index', ['category' => 2])); ?>">
                                <i class="uil uil-tshirt me-2"></i>Fashion
                            </a></li>
                            <li><a class="dropdown-item" href="<?php echo e(route('products.index', ['category' => 3])); ?>">
                                <i class="uil uil-home me-2"></i>Rumah Tangga
                            </a></li>
                            <li><a class="dropdown-item" href="<?php echo e(route('products.index', ['category' => 4])); ?>">
                                <i class="uil uil-dumbbell me-2"></i>Olahraga
                            </a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('products.index')); ?>">
                            <i class="uil uil-shopping-bag me-1"></i>Semua Produk
                        </a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <?php if(auth()->guard()->check()): ?>
                        <li class="nav-item">
                            <a class="nav-link position-relative" href="<?php echo e(route('cart.index')); ?>">
                                <i class="uil uil-shopping-cart me-1"></i>Keranjang
                                <span class="cart-badge" id="cart-count"><?php echo e(auth()->user()->cartItems->count()); ?></span>
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="uil uil-user me-1"></i><?php echo e(auth()->user()->name); ?>

                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?php echo e(route('profile')); ?>">
                                    <i class="uil uil-user-circle me-2"></i>Profil
                                </a></li>
                                <li><a class="dropdown-item" href="<?php echo e(route('orders.index')); ?>">
                                    <i class="uil uil-receipt me-2"></i>Pesanan Saya
                                </a></li>
                                <?php if(auth()->user()->isAdmin()): ?>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="<?php echo e(route('admin.dashboard')); ?>">
                                        <i class="uil uil-setting me-2"></i>Admin Panel
                                    </a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="dropdown-item">
                                            <i class="uil uil-signout me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('login')); ?>">
                                <i class="uil uil-signin me-1"></i>Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo e(route('register')); ?>">
                                <i class="uil uil-user-plus me-1"></i>Daftar
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="container-fluid">
        <?php if(session('success')): ?>
            <div class="alert alert-success alert-dismissible fade show m-3" role="alert">
                <i class="fas fa-check-circle"></i> <?php echo e(session('success')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show m-3" role="alert">
                <i class="fas fa-exclamation-circle"></i> <?php echo e(session('error')); ?>

                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5><i class="uil uil-store me-2"></i>Serba Ada</h5>
                    <p>E-commerce terlengkap dengan produk berkualitas dan harga terbaik. Belanja online dengan mudah dan aman.</p>
                    <div class="social-links">
                        <a href="#" class="me-3"><i class="uil uil-facebook-f"></i></a>
                        <a href="#" class="me-3"><i class="uil uil-twitter"></i></a>
                        <a href="#" class="me-3"><i class="uil uil-instagram"></i></a>
                        <a href="#"><i class="uil uil-youtube"></i></a>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Kategori Populer</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo e(route('products.index', ['category' => 1])); ?>">Elektronik</a></li>
                        <li><a href="<?php echo e(route('products.index', ['category' => 2])); ?>">Fashion</a></li>
                        <li><a href="<?php echo e(route('products.index', ['category' => 3])); ?>">Rumah Tangga</a></li>
                        <li><a href="<?php echo e(route('products.index', ['category' => 4])); ?>">Olahraga</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Layanan</h5>
                    <ul class="list-unstyled">
                        <li><a href="#">Pengiriman Gratis</a></li>
                        <li><a href="#">Garansi Produk</a></li>
                        <li><a href="#">Bantuan 24/7</a></li>
                        <li><a href="#">Kebijakan Pengembalian</a></li>
                    </ul>
                </div>
                
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5>Kontak</h5>
                    <ul class="list-unstyled">
                        <li><i class="uil uil-map-marker me-2"></i>Jakarta, Indonesia</li>
                        <li><i class="uil uil-phone me-2"></i>(021) 1234-5678</li>
                        <li><i class="uil uil-envelope me-2"></i>info@serbaada.com</li>
                        <li><i class="uil uil-clock me-2"></i>Senin - Jumat: 08:00 - 17:00</li>
                    </ul>
                </div>
            </div>
            
            <hr class="my-4">
            
            <div class="row align-items-center">
                <div class="col-md-6">
                    <p class="mb-0">&copy; 2024 Serba Ada. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-end">
                    <img src="https://via.placeholder.com/200x30/fff/333?text=Payment+Methods" alt="Payment Methods" class="img-fluid">
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        // CSRF Token setup for AJAX
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        // Auto-hide alerts after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut();
        }, 5000);
        
        // Add to cart functionality
        $(document).on('click', '.add-to-cart', function() {
            var productId = $(this).data('product-id');
            var productName = $(this).data('product-name');
            var button = $(this);
            
            // Disable button to prevent double click
            button.prop('disabled', true);
            button.html('<i class="fas fa-spinner fa-spin"></i> Menambah...');
            
            $.ajax({
                url: '<?php echo e(route("cart.add")); ?>',
                method: 'POST',
                data: {
                    product_id: productId,
                    quantity: 1
                },
                success: function(response) {
                    // Show success message
                    showAlert('success', productName + ' berhasil ditambahkan ke keranjang!');
                    
                    // Update cart count
                    updateCartCount();
                    
                    // Reset button
                    button.prop('disabled', false);
                    button.html('<i class="fas fa-cart-plus me-1"></i>Tambah ke Keranjang');
                },
                error: function(xhr) {
                    var errorMessage = 'Terjadi kesalahan saat menambahkan produk ke keranjang.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    
                    showAlert('error', errorMessage);
                    
                    // Reset button
                    button.prop('disabled', false);
                    button.html('<i class="fas fa-cart-plus me-1"></i>Tambah ke Keranjang');
                }
            });
        });
        
        function showAlert(type, message) {
            var alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
            var icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
            
            var alertHtml = '<div class="alert ' + alertClass + ' alert-dismissible fade show m-3" role="alert">' +
                '<i class="fas ' + icon + '"></i> ' + message +
                '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
                '</div>';
            
            $('main').prepend(alertHtml);
            
            // Auto-hide after 5 seconds
            setTimeout(function() {
                $('.alert').fadeOut();
            }, 5000);
        }
        
        function updateCartCount() {
            var currentCount = parseInt($('#cart-count').text()) || 0;
            $('#cart-count').text(currentCount + 1);
        }
    </script>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH /Applications/XAMPP/xamppfiles/htdocs/app/resources/views/layouts/app.blade.php ENDPATH**/ ?>