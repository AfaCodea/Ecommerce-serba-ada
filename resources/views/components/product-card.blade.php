<div class="card h-100 shadow-sm product-card position-relative">
    <!-- Sale Badge -->
    @if($product->price < 1000000)
        <span class="badge-sale">Sale</span>
    @endif
    
    <!-- New Badge -->
    @if($product->created_at->diffInDays() < 7)
        <span class="badge-new">New</span>
    @endif
    
    <!-- Product Image -->
    <div class="position-relative">
        <img src="{{ $product->primaryImage?->image_path ?? 'https://images.unsplash.com/photo-1560472354-b33ff0c44a43?w=400&h=300&fit=crop' }}" 
             class="card-img-top" 
             alt="{{ $product->name }}"
             style="height: 250px; object-fit: cover;">
        
        <!-- Quick Actions -->
        <div class="position-absolute top-0 end-0 p-2" style="opacity: 0; transition: opacity 0.3s;">
            <button class="btn btn-light btn-sm rounded-circle me-1" title="Add to Wishlist">
                <i class="uil uil-heart"></i>
            </button>
            <button class="btn btn-light btn-sm rounded-circle" title="Quick View">
                <i class="uil uil-eye"></i>
            </button>
        </div>
    </div>
    
    <!-- Card Body -->
    <div class="card-body d-flex flex-column p-3">
        <!-- Category -->
        <small class="text-muted mb-1">{{ $product->category->name }}</small>
        
        <!-- Product Name -->
        <h6 class="card-title mb-2">{{ Str::limit($product->name, 50) }}</h6>
        
        <!-- Description -->
        <p class="card-text text-muted small mb-3 flex-grow-1">
            {{ Str::limit($product->short_description, 80) }}
        </p>
        
        <!-- Price -->
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <span class="price">{{ $product->formatted_price }}</span>
                @if($product->price > 2000000)
                    <small class="old-price ms-2">Rp {{ number_format($product->price * 1.2, 0, ',', '.') }}</small>
                @endif
            </div>
            <small class="text-muted">
                <i class="uil uil-package me-1"></i>{{ $product->stock_quantity }}
            </small>
        </div>
        
        <!-- Actions -->
        <div class="d-grid gap-2">
            <a href="{{ route('products.show', $product->slug) }}" 
               class="btn btn-outline-primary btn-sm">
                <i class="uil uil-eye me-1"></i>Lihat Detail
            </a>
            
            @auth
                @if($product->isInStock())
                    <button class="btn btn-primary btn-sm add-to-cart w-100" 
                            data-product-id="{{ $product->id }}"
                            data-product-name="{{ $product->name }}">
                        <i class="uil uil-shopping-cart me-1"></i>Tambah ke Keranjang
                    </button>
                @else
                    <button class="btn btn-secondary btn-sm" disabled>
                        <i class="uil uil-times me-1"></i>Stok Habis
                    </button>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                    <i class="uil uil-shopping-cart me-1"></i>Tambah ke Keranjang
                </a>
            @endauth
        </div>
    </div>
</div>
