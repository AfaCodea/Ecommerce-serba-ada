@extends('layouts.app')

@section('title', 'Detail Pesanan - Serba Ada')

@section('content')
<div class="container py-4">
    <!-- Breadcrumb -->
    <x-breadcrumb :items="[
        ['label' => 'Beranda', 'url' => route('home')],
        ['label' => 'Pesanan Saya', 'url' => route('orders.index')],
        ['label' => $order->order_number, 'url' => '#']
    ]" />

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
                            <strong>Metode Pembayaran:</strong><br>
                            {{ $order->payment_method ? ucfirst($order->payment_method) : 'Belum dipilih' }}
                        </div>
                        <div class="col-md-6">
                            <strong>Status Pembayaran:</strong><br>
                            <span class="badge bg-{{ $order->payment_status === 'paid' ? 'success' : 'warning' }}">
                                {{ ucfirst($order->payment_status) }}
                            </span>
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
                            <div class="col-md-6">
                                <h6 class="mb-1">{{ $item->product->name }}</h6>
                                <small class="text-muted">{{ $item->product->category->name }}</small>
                            </div>
                            <div class="col-md-2 text-center">
                                <span class="badge" style="background-color: var(--secondary-color); color: white;">{{ $item->quantity }}</span>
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
            <div class="card">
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

                    @if($order->status === 'pending')
                        <div class="alert alert-warning">
                            <i class="fas fa-clock"></i>
                            <strong>Menunggu Pembayaran</strong><br>
                            Silakan lakukan pembayaran sesuai dengan metode yang dipilih.
                        </div>
                    @elseif($order->status === 'paid')
                        <div class="alert alert-info">
                            <i class="fas fa-check"></i>
                            <strong>Pembayaran Diterima</strong><br>
                            Pesanan Anda sedang diproses.
                        </div>
                    @elseif($order->status === 'processing')
                        <div class="alert alert-primary">
                            <i class="fas fa-cog"></i>
                            <strong>Sedang Diproses</strong><br>
                            Pesanan Anda sedang disiapkan.
                        </div>
                    @elseif($order->status === 'shipped')
                        <div class="alert alert-success">
                            <i class="fas fa-truck"></i>
                            <strong>Dikirim</strong><br>
                            Pesanan Anda sedang dalam perjalanan.
                        </div>
                    @elseif($order->status === 'delivered')
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            <strong>Selesai</strong><br>
                            Pesanan telah diterima.
                        </div>
                    @elseif($order->status === 'cancelled')
                        <div class="alert alert-danger">
                            <i class="fas fa-times"></i>
                            <strong>Dibatalkan</strong><br>
                            Pesanan telah dibatalkan.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
