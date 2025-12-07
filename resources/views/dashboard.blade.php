@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid py-4">
    <!-- Welcome Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0">Welcome back, {{ $user->first_name ?? $user->email }}!</h1>
                        <p class="mb-0 text-white-75">Here's what's happening with your inventory today.</p>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <span class="text-white-75">
                            <i class="fas fa-calendar-alt me-2"></i>
                            {{ now()->format('l, F j, Y') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Stats Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="stat-icon bg-primary text-white">
                                <i class="fas fa-boxes"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="card-title text-muted mb-1">Total Items</h5>
                            <h2 class="mb-0">{{ $stats['total_items'] }}</h2>
                        </div>
                    </div>
                    <div class="mt-3">
                        <span class="text-success">
                            <i class="fas fa-arrow-up me-1"></i>
                            {{ $quickStats['new_items_this_month'] }} new this month
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="stat-icon bg-success text-white">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="card-title text-muted mb-1">Total Value</h5>
                            <h2 class="mb-0">₱{{ number_format($stats['total_value'], 2) }}</h2>
                        </div>
                    </div>
                    <div class="mt-3">
                        @if($quickStats['highest_value_item'])
                            <small class="text-muted">
                                Highest: {{ $quickStats['highest_value_item']->name }}
                            </small>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="stat-icon bg-warning text-white">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="card-title text-muted mb-1">Low Stock</h5>
                            <h2 class="mb-0">{{ $stats['low_stock'] }}</h2>
                        </div>
                    </div>
                    <div class="mt-3">
                        @if($quickStats['items_needing_reorder'] > 0)
                            <span class="text-warning">
                                <i class="fas fa-bell me-1"></i>
                                {{ $quickStats['items_needing_reorder'] }} need reorder
                            </span>
                        @else
                            <span class="text-success">
                                <i class="fas fa-check me-1"></i>
                                All good
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stat-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="stat-icon bg-info text-white">
                                <i class="fas fa-tags"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="card-title text-muted mb-1">Categories</h5>
                            <h2 class="mb-0">{{ $stats['total_categories'] }}</h2>
                        </div>
                    </div>
                    <div class="mt-3">
                        @if($categories->isNotEmpty())
                            <small class="text-muted">
                                Top: {{ $categories->first()->category }}
                            </small>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Detailed Stats -->
    <div class="row">
        <!-- Left Column: Inventory Overview -->
        <div class="col-lg-8 mb-4">
            <!-- Monthly Trend -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-line text-primary me-2"></i>
                        Inventory Value Trend (Last 6 Months)
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="trendChart" height="250"></canvas>
                </div>
            </div>

            <!-- Recent Items & Low Stock -->
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="mb-0">
                                <i class="fas fa-history text-info me-2"></i>
                                Recent Items
                            </h5>
                        </div>
                        <div class="card-body">
                            @if($recentItems->isEmpty())
                                <div class="text-center py-3">
                                    <i class="fas fa-box fa-2x text-muted mb-2"></i>
                                    <p class="text-muted mb-0">No recent items</p>
                                </div>
                            @else
                                <div class="list-group list-group-flush">
                                    @foreach($recentItems as $item)
                                        <div class="list-group-item border-0 px-0 py-2">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar bg-primary bg-opacity-10 text-primary me-3">
                                                    <i class="fas fa-box"></i>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-0">{{ Str::limit($item->name, 20) }}</h6>
                                                    <small class="text-muted">
                                                        {{ $item->category }} • {{ $item->quantity }} pcs
                                                    </small>
                                                </div>
                                                <div class="text-end">
                                                    <span class="badge {{ $item->status_badge }}">
                                                        {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            <div class="mt-3">
                                <a href="{{ route('inventory.index') }}" class="btn btn-outline-primary btn-sm w-100">
                                    <i class="fas fa-arrow-right me-2"></i> View All Inventory
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="mb-0">
                                <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                                Stock Alerts
                            </h5>
                        </div>
                        <div class="card-body">
                            @if($lowStockItems->isEmpty())
                                <div class="text-center py-3">
                                    <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                                    <p class="text-success mb-0">No stock alerts</p>
                                    <small class="text-muted">All items are well-stocked</small>
                                </div>
                            @else
                                <div class="list-group list-group-flush">
                                    @foreach($lowStockItems as $item)
                                        <div class="list-group-item border-0 px-0 py-2">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar bg-warning bg-opacity-10 text-warning me-3">
                                                    <i class="fas fa-exclamation"></i>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-0">{{ Str::limit($item->name, 20) }}</h6>
                                                    <small class="text-muted">
                                                        Current: {{ $item->quantity }} • Reorder: {{ $item->reorder_level }}
                                                    </small>
                                                </div>
                                                <div class="text-end">
                                                    <span class="badge {{ $item->status_badge }}">
                                                        {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            @if($quickStats['items_needing_reorder'] > 0)
                                <div class="mt-3">
                                    <a href="{{ route('inventory.index') }}?status=low_stock" class="btn btn-warning btn-sm w-100">
                                        <i class="fas fa-shopping-cart me-2"></i> Reorder Items
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Quick Actions & Categories -->
        <div class="col-lg-4 mb-4">
            <!-- Quick Actions -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-bolt text-success me-2"></i>
                        Quick Actions
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('inventory.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i> Add New Item
                        </a>
                        <a href="{{ route('inventory.index') }}" class="btn btn-outline-primary">
                            <i class="fas fa-boxes me-2"></i> View All Inventory
                        </a>
                        <a href="{{ route('inventory.index') }}?status=low_stock" class="btn btn-outline-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i> View Low Stock
                        </a>
                        <a href="{{ route('inventory.index') }}?status=out_of_stock" class="btn btn-outline-danger">
                            <i class="fas fa-times-circle me-2"></i> View Out of Stock
                        </a>
                    </div>
                </div>
            </div>

            <!-- Categories Distribution -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-pie text-info me-2"></i>
                        Categories Distribution
                    </h5>
                </div>
                <div class="card-body">
                    @if($categories->isEmpty())
                        <div class="text-center py-3">
                            <i class="fas fa-tags fa-2x text-muted mb-2"></i>
                            <p class="text-muted mb-0">No categories yet</p>
                        </div>
                    @else
                        <canvas id="categoriesChart" height="200"></canvas>
                        <div class="mt-3">
                            <div class="list-group list-group-flush">
                                @foreach($categories as $category)
                                    <div class="list-group-item border-0 px-0 py-1">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span>{{ $category->category }}</span>
                                            <span class="badge bg-secondary">{{ $category->count }}</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- System Status -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0">
                        <i class="fas fa-server text-purple me-2"></i>
                        System Status
                    </h5>
                </div>
                <div class="card-body">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item border-0 px-0 py-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Inventory Items</span>
                                <span class="badge bg-primary">{{ $stats['total_items'] }}</span>
                            </div>
                        </div>
                        <div class="list-group-item border-0 px-0 py-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <span>In Stock</span>
                                <span class="badge bg-success">{{ $stats['in_stock'] }}</span>
                            </div>
                        </div>
                        <div class="list-group-item border-0 px-0 py-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Low Stock</span>
                                <span class="badge bg-warning">{{ $stats['low_stock'] }}</span>
                            </div>
                        </div>
                        <div class="list-group-item border-0 px-0 py-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Out of Stock</span>
                                <span class="badge bg-danger">{{ $stats['out_of_stock'] }}</span>
                            </div>
                        </div>
                        <div class="list-group-item border-0 px-0 py-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <span>Total Value</span>
                                <span class="badge bg-purple">₱{{ number_format($stats['total_value'], 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Monthly Trend Chart
        const trendCtx = document.getElementById('trendChart');
        if (trendCtx) {
            const trendData = @json($monthlyTrend);
            
            new Chart(trendCtx, {
                type: 'line',
                data: {
                    labels: trendData.map(item => item.month),
                    datasets: [{
                        label: 'Inventory Value',
                        data: trendData.map(item => item.value),
                        borderColor: '#4361ee',
                        backgroundColor: 'rgba(67, 97, 238, 0.1)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return '₱' + context.parsed.y.toLocaleString();
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '₱' + value.toLocaleString();
                                }
                            }
                        }
                    }
                }
            });
        }

        // Categories Chart
        const categoriesCtx = document.getElementById('categoriesChart');
        if (categoriesCtx) {
            const categoriesData = @json($categories);
            const colors = [
                '#4361ee', '#3a0ca3', '#7209b7', '#f72585', 
                '#4cc9f0', '#2ecc71', '#f39c12', '#e74c3c',
                '#3498db', '#9b59b6'
            ];
            
            new Chart(categoriesCtx, {
                type: 'doughnut',
                data: {
                    labels: categoriesData.map(item => item.category),
                    datasets: [{
                        data: categoriesData.map(item => item.count),
                        backgroundColor: colors.slice(0, categoriesData.length),
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    cutout: '70%'
                }
            });
        }

        // Refresh data every 5 minutes
        setTimeout(() => {
            window.location.reload();
        }, 300000); // 5 minutes

        // Add some animations
        const cards = document.querySelectorAll('.stat-card, .card');
        cards.forEach((card, index) => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0)';
            }, index * 100);
        });
    });
</script>
@endpush