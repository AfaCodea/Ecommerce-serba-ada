@extends('layouts.app')

@section('title', 'Keranjang Belanja - Serba Ada')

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
                            <div class="row align-items-center mb-3 pb-3 border-bottom">
                                <div class="col-md-2">
                                    <img src="{{ $item->product->primaryImage?->image_path ?? '/images/no-image.jpg' }}" 
                                         class="img-fluid rounded" alt="{{ $item->product->name }}"
                                         style="height: 80px; object-fit: cover;">
                                </div>
                                
                                <div class="col-md-4">
                                    <h6 class="mb-1">{{ $item->product->name }}</h6>
                                    <small class="text-muted">{{ $item->product->category->name }}</small>
                                </div>
                                
                                <div class="col-md-2">
                                    <span class="fw-bold">{{ $item->product->formatted_price }}</span>
                                </div>
                                
                                <div class="col-md-2">
                                    <form method="POST" action="{{ route('cart.update', $item) }}" class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <input type="number" name="quantity" value="{{ $item->quantity }}" 
                                               min="1" max="{{ $item->product->stock_quantity }}" 
                                               class="form-control form-control-sm" 
                                               onchange="this.form.submit()">
                                    </form>
                                </div>
                                
                                <div class="col-md-1">
                                    <span class="fw-bold">{{ $item->formatted_total }}</span>
                                </div>
                                
                                <div class="col-md-1">
                                    <form method="POST" action="{{ route('cart.remove', $item) }}" 
                                          onsubmit="return confirm('Hapus produk dari keranjang?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                        
                        <div class="row">
                            <div class="col-12 text-end">
                                <a href="{{ route('products.index') }}" class="btn btn-outline-primary">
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
                        
                        <a href="{{ route('checkout') }}" class="btn btn-primary w-100 mb-2">
                            <i class="fas fa-credit-card"></i> Checkout
                        </a>
                        
                        <small class="text-muted d-block text-center">
                            <i class="fas fa-shield-alt"></i> Pembayaran aman dan terjamin
                        </small>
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
