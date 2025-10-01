@extends('layouts.admin')

@section('title', 'Dashboard Admin - Serba Ada')
@section('page-title', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card text-white" style="background-color: var(--primary-color);">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $stats['total_products'] }}</h4>
                        <p class="mb-0">Total Produk</p>
                    </div>
                    <i class="fas fa-box fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-white" style="background-color: var(--success-color);">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $stats['total_orders'] }}</h4>
                        <p class="mb-0">Total Pesanan</p>
                    </div>
                    <i class="fas fa-shopping-cart fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-white" style="background-color: var(--secondary-color);">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $stats['total_users'] }}</h4>
                        <p class="mb-0">Total Pengguna</p>
                    </div>
                    <i class="fas fa-users fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card text-white" style="background-color: var(--warning-color);">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</h4>
                        <p class="mb-0">Total Pendapatan</p>
                    </div>
                    <i class="fas fa-dollar-sign fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Order Status Cards -->
<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card border-warning">
            <div class="card-body text-center">
                <i class="uil uil-clock fa-2x mb-2" style="color: var(--warning-color);"></i>
                <h4>{{ $stats['pending_orders'] }}</h4>
                <p class="mb-0">Pesanan Menunggu</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-3">
        <div class="card border-success">
            <div class="card-body text-center">
                <i class="uil uil-check-circle fa-2x mb-2" style="color: var(--success-color);"></i>
                <h4>{{ $stats['completed_orders'] }}</h4>
                <p class="mb-0">Pesanan Selesai</p>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-list"></i> Pesanan Terbaru
        </h5>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-primary">
            Lihat Semua
        </a>
    </div>
    <div class="card-body">
        @if($recentOrders->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>No. Pesanan</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                            <tr>
                                <td>
                                    <strong>{{ $order->order_number }}</strong>
                                </td>
                                <td>{{ $order->user->name }}</td>
                                <td>{{ $order->formatted_total }}</td>
                                <td>
                                    <span class="badge bg-{{ $order->status_badge }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-4">
                <i class="fas fa-shopping-cart fa-2x text-muted mb-3"></i>
                <p class="text-muted">Belum ada pesanan</p>
            </div>
        @endif
    </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-bolt"></i> Aksi Cepat
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.products.create') }}" class="btn btn-outline-primary w-100">
                            <i class="fas fa-plus"></i><br>
                            Tambah Produk
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.categories.create') }}" class="btn btn-outline-success w-100">
                            <i class="fas fa-tags"></i><br>
                            Tambah Kategori
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-info w-100">
                            <i class="fas fa-shopping-cart"></i><br>
                            Kelola Pesanan
                        </a>
                    </div>
                    <div class="col-md-3 mb-3">
                        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-eye"></i><br>
                            Lihat Website
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
