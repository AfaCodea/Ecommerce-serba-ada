@extends('layouts.app')

@section('title', 'Pesanan Saya - Serba Ada')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">
        <i class="fas fa-shopping-bag"></i> Pesanan Saya
    </h2>
    
    @if($orders->count() > 0)
        <div class="row">
            @foreach($orders as $order)
                <div class="col-12 mb-4">
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="mb-0">
                                    <strong>{{ $order->order_number }}</strong>
                                </h6>
                                <small class="text-muted">
                                    {{ $order->created_at->format('d F Y, H:i') }}
                                </small>
                            </div>
                            <div>
                                <span class="badge bg-{{ $order->status_badge }} fs-6">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <h6>Produk:</h6>
                                    @foreach($order->items as $item)
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>{{ $item->product->name }} x{{ $item->quantity }}</span>
                                            <span>{{ $item->formatted_total }}</span>
                                        </div>
                                    @endforeach
                                </div>
                                <div class="col-md-4 text-md-end">
                                    <h6>Total: {{ $order->formatted_total }}</h6>
                                    <p class="text-muted mb-0">
                                        <small>{{ $order->payment_method ? ucfirst($order->payment_method) : 'Belum dipilih' }}</small>
                                    </p>
                                </div>
                            </div>
                            <div class="mt-3">
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye"></i> Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $orders->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="fas fa-shopping-bag fa-3x text-muted mb-3"></i>
            <h4>Belum Ada Pesanan</h4>
            <p class="text-muted">Anda belum melakukan pembelian apapun.</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary">
                <i class="fas fa-shopping-bag"></i> Mulai Belanja
            </a>
        </div>
    @endif
</div>
@endsection
