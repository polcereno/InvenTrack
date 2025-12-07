@extends('layouts.app')

@section('title', 'Inventory Management')

@section('content')
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0">Inventory Management</h1>
                        <p class="mb-0 text-white-75">Manage your products and stock levels</p>
                    </div>
                    <a href="{{ route('inventory.create') }}" class="btn btn-light">
                        <i class="fas fa-plus me-2"></i> Add New Item
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row">
        <div class="col-xl-2 col-md-4 col-6 mb-4">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="stat-icon bg-primary text-white mx-auto mb-3">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <h5 class="card-title text-muted mb-1">Total Items</h5>
                    <h2 class="mb-0">{{ $stats['total_items'] }}</h2>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 col-6 mb-4">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="stat-icon bg-success text-white mx-auto mb-3">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h5 class="card-title text-muted mb-1">In Stock</h5>
                    <h2 class="mb-0">{{ $stats['in_stock'] }}</h2>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 col-6 mb-4">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="stat-icon bg-warning text-white mx-auto mb-3">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h5 class="card-title text-muted mb-1">Low Stock</h5>
                    <h2 class="mb-0">{{ $stats['low_stock'] }}</h2>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 col-6 mb-4">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="stat-icon bg-danger text-white mx-auto mb-3">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <h5 class="card-title text-muted mb-1">Out of Stock</h5>
                    <h2 class="mb-0">{{ $stats['out_of_stock'] }}</h2>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 col-6 mb-4">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="stat-icon bg-info text-white mx-auto mb-3">
                        <i class="fas fa-tags"></i>
                    </div>
                    <h5 class="card-title text-muted mb-1">Categories</h5>
                    <h2 class="mb-0">{{ $stats['total_categories'] }}</h2>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 col-6 mb-4">
            <div class="card stat-card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="stat-icon bg-purple text-white mx-auto mb-3">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <h5 class="card-title text-muted mb-1">Total Value</h5>
                    <h2 class="mb-0">₱{{ number_format($stats['total_value'], 2) }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('inventory.index') }}" method="GET" class="row g-3">
                        <div class="col-md-3">
                            <input type="text" name="search" class="form-control" 
                                   placeholder="Search by name or SKU..." 
                                   value="{{ request('search') }}"
                                   onkeydown="if(event.key === 'Enter') this.form.submit()">
                        </div>
                        <div class="col-md-2">
                            <select name="category" class="form-control" onchange="this.form.submit()">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    @if($category)
                                        <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                                            {{ $category }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="status" class="form-control" onchange="this.form.submit()">
                                <option value="">All Status</option>
                                <option value="in_stock" {{ request('status') == 'in_stock' ? 'selected' : '' }}>In Stock</option>
                                <option value="low_stock" {{ request('status') == 'low_stock' ? 'selected' : '' }}>Low Stock</option>
                                <option value="out_of_stock" {{ request('status') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-2"></i> Filter
                            </button>
                        </div>
                        <div class="col-md-2">
                            <a href="{{ route('inventory.index') }}" class="btn btn-outline-secondary w-100">
                                <i class="fas fa-redo me-2"></i> Clear Filters
                            </a>
                        </div>
                        @if(request()->hasAny(['search', 'category', 'status']))
                            <div class="col-12 mt-3">
                                <div class="alert alert-info py-2">
                                    <small>
                                        <i class="fas fa-filter me-2"></i>
                                        Active filters: 
                                        @if(request('search'))
                                            <span class="badge bg-primary me-2">Search: "{{ request('search') }}"</span>
                                        @endif
                                        @if(request('category'))
                                            <span class="badge bg-secondary me-2">Category: {{ request('category') }}</span>
                                        @endif
                                        @if(request('status'))
                                            <span class="badge bg-info me-2">Status: {{ ucfirst(str_replace('_', ' ', request('status'))) }}</span>
                                        @endif
                                    </small>
                                </div>
                            </div>
                        @endif
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Inventory Table -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show m-4" role="alert">
                            <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($inventory->isEmpty())
                        <div class="text-center py-5">
                            <i class="fas fa-boxes fa-4x text-muted mb-3"></i>
                            <h4 class="text-muted">No inventory items found</h4>
                            @if(request()->hasAny(['search', 'category', 'status']))
                                <p class="text-muted mb-4">Try changing your search or filter criteria</p>
                                <a href="{{ route('inventory.index') }}" class="btn btn-outline-primary me-2">
                                    <i class="fas fa-redo me-2"></i> Clear Filters
                                </a>
                            @else
                                <p class="text-muted mb-4">Get started by adding your first inventory item</p>
                            @endif
                            <a href="{{ route('inventory.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i> Add First Item
                            </a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover mb-0 inventory-table">
                                <thead>
                                    <tr>
                                        <th class="ps-4">Product</th>
                                        <th>SKU</th>
                                        <th>Category</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th>Value</th>
                                        <th>Status</th>
                                        <th>Location</th>
                                        <th class="text-end pe-4">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($inventory as $item)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar bg-primary bg-opacity-10 text-primary me-3">
                                                        <i class="fas fa-box"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0">{{ $item->name }}</h6>
                                                        <small class="text-muted">{{ Str::limit($item->description, 30) }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark">{{ $item->sku }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">{{ $item->category }}</span>
                                            </td>
                                            <td>
                                                <div>
                                                    <strong>{{ $item->quantity }}</strong>
                                                    @if($item->needs_reorder)
                                                        <small class="text-warning d-block">Reorder: {{ $item->reorder_level }}</small>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <strong>{{ $item->formatted_price }}</strong>
                                            </td>
                                            <td>
                                                <strong>{{ $item->total_value }}</strong>
                                            </td>
                                            <td>
                                                <span class="status-badge {{ $item->status_badge }}">
                                                    {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                                </span>
                                            </td>
                                            <td>
                                                @if($item->location)
                                                    <span class="badge bg-light text-dark">{{ $item->location }}</span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-end pe-4">
                                                <div class="d-flex gap-2">
                                                    <a href="{{ route('inventory.edit', $item->id) }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('inventory.destroy', $item->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this item?')">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
                @if($inventory->hasPages())
                    <div class="card-footer border-0 bg-white">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="text-muted">
                                Showing {{ $inventory->firstItem() }} to {{ $inventory->lastItem() }} of {{ $inventory->total() }} items
                            </div>
                            <div>
                                {{ $inventory->withQueryString()->links() }}
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Quick view functionality
        const quickViewBtns = document.querySelectorAll('.quick-view-btn');
        quickViewBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const itemId = this.dataset.id;
                // Implement quick view modal
                alert('Quick view for item ' + itemId);
            });
        });

        // Auto-submit search on Enter key
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput) {
            searchInput.addEventListener('keyup', function(event) {
                if (event.key === 'Enter') {
                    this.form.submit();
                }
            });
        }
    });

    function exportInventory() {
        const form = document.getElementById('exportForm');
        const format = form.querySelector('select[name="format"]').value;
        const includeFilters = form.querySelector('#includeFilters').checked;
        
        // Get current filters
        const search = new URLSearchParams(window.location.search);
        let exportUrl = '/export/inventory?format=' + format;
        
        if (includeFilters) {
            if (search.has('search')) exportUrl += '&search=' + encodeURIComponent(search.get('search'));
            if (search.has('category')) exportUrl += '&category=' + encodeURIComponent(search.get('category'));
            if (search.has('status')) exportUrl += '&status=' + encodeURIComponent(search.get('status'));
        }
        
        // Create download link
        const link = document.createElement('a');
        link.href = exportUrl;
        link.click();
        
        // Close modal
        const modal = bootstrap.Modal.getInstance(document.getElementById('exportModal'));
        if (modal) {
            modal.hide();
        }
    }

    // Status filter highlighting
    const currentStatus = new URLSearchParams(window.location.search).get('status');
    if (currentStatus) {
        document.querySelector(`select[name="status"]`).value = currentStatus;
    }
</script>
@endpush