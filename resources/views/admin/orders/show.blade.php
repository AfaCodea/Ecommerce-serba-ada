@extends('layouts.admin')

@section('title', 'Detail Pesanan - Serba Ada')
@section('page-title', 'Detail Pesanan')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <!-- Order Details -->
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-receipt"></i> Detail Pesanan
                </h5>
                <span class="badge bg-{{ $order->status_badge }} fs-6">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Nomor Pesanan:</strong><br>
                        {{ $order->order_number }}
                    </div>
                    <div class="col-md-6">
                        <strong>Tanggal Pesanan:</strong><br>
                        {{ $order->created_at->format('d F Y, H:i') }}
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Pelanggan:</strong><br>
                        {{ $order->user->name }}<br>
                        <small class="text-muted">{{ $order->user->email }}</small>
                    </div>
                    <div class="col-md-6">
                        <strong>Metode Pembayaran:</strong><br>
                        {{ $order->payment_method ? ucfirst($order->payment_method) : 'Belum dipilih' }}
                    </div>
                </div>

                @if($order->notes)
                    <div class="mb-3">
                        <strong>Catatan:</strong><br>
                        {{ $order->notes }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Order Items -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-box"></i> Produk yang Dipesan
                </h5>
            </div>
            <div class="card-body">
                @foreach($order->items as $item)
                    <div class="row align-items-center mb-3 pb-3 border-bottom">
                        <div class="col-md-2">
                            <img src="{{ $item->product->primaryImage?->image_path ?? '/images/no-image.jpg' }}" 
                                 class="img-fluid rounded" alt="{{ $item->product->name }}"
                                 style="height: 60px; object-fit: cover;">
                        </div>
                        <div class="col-md-4">
                            <h6 class="mb-1">{{ $item->product->name }}</h6>
                            <small class="text-muted">{{ $item->product->category->name }}</small>
                        </div>
                        <div class="col-md-2 text-center">
                            <span class="badge" style="background-color: var(--secondary-color); color: white;">{{ $item->quantity }}</span>
                        </div>
                        <div class="col-md-2 text-center">
                            {{ $item->formatted_price }}
                        </div>
                        <div class="col-md-2 text-end">
                            <strong>{{ $item->formatted_total }}</strong>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Shipping Address -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-map-marker-alt"></i> Alamat Pengiriman
                </h5>
            </div>
            <div class="card-body">
                <p class="mb-0">{{ $order->shipping_address }}</p>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Order Summary -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-calculator"></i> Ringkasan Pesanan
                </h5>
            </div>
            <div class="card-body">
                @php
                    $subtotal = $order->items->sum('total');
                    $shipping = 15000;
                @endphp
                
                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal:</span>
                    <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Ongkir:</span>
                    <span>Rp {{ number_format($shipping, 0, ',', '.') }}</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between mb-3">
                    <strong>Total:</strong>
                    <strong>{{ $order->formatted_total }}</strong>
                </div>
            </div>
        </div>

        <!-- Status Update -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-cog"></i> Update Status
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status Pesanan</label>
                        <select class="form-select" id="status" name="status">
                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>
                                Menunggu Pembayaran
                            </option>
                            <option value="paid" {{ $order->status === 'paid' ? 'selected' : '' }}>
                                Dibayar
                            </option>
                            <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>
                                Sedang Diproses
                            </option>
                            <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>
                                Dikirim
                            </option>
                            <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>
                                Selesai
                            </option>
                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>
                                Dibatalkan
                            </option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save"></i> Update Status
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
