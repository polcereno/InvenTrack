@extends('layouts.app')

@section('title', 'Add New Inventory Item')

@section('content')
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0">Add New Inventory Item</h1>
                        <p class="mb-0 text-white-75">Add a new product to your inventory</p>
                    </div>
                    <a href="{{ route('inventory.index') }}" class="btn btn-light">
                        <i class="fas fa-arrow-left me-2"></i> Back to Inventory
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="{{ route('inventory.store') }}" method="POST" id="inventoryForm">
                        @csrf
                        
                        <div class="row">
                            <!-- Basic Information -->
                            <div class="col-md-8">
                                <div class="card border-0 bg-light mb-4">
                                    <div class="card-header bg-white border-0">
                                        <h5 class="mb-0">Basic Information</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="name" class="form-label">Product Name *</label>
                                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                                       id="name" name="name" value="{{ old('name') }}" required>
                                                @error('name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label for="sku" class="form-label">SKU (Stock Keeping Unit) *</label>
                                                <input type="text" class="form-control @error('sku') is-invalid @enderror" 
                                                       id="sku" name="sku" value="{{ old('sku') }}" required>
                                                <small class="text-muted">Unique identifier for this product</small>
                                                @error('sku')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <div class="col-12 mb-3">
                                                <label for="description" class="form-label">Description</label>
                                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                                          id="description" name="description" rows="3">{{ old('description') }}</textarea>
                                                @error('description')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label for="category" class="form-label">Category *</label>
                                                <input type="text" class="form-control @error('category') is-invalid @enderror" 
                                                       id="category" name="category" value="{{ old('category') }}" required 
                                                       list="categorySuggestions">
                                                <datalist id="categorySuggestions">
                                                    <option value="Electronics">
                                                    <option value="Clothing">
                                                    <option value="Food & Beverage">
                                                    <option value="Office Supplies">
                                                    <option value="Medical Supplies">
                                                    <option value="Automotive">
                                                    <option value="Home & Garden">
                                                    <option value="Sports & Outdoors">
                                                </datalist>
                                                @error('category')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label for="location" class="form-label">Storage Location</label>
                                                <input type="text" class="form-control @error('location') is-invalid @enderror" 
                                                       id="location" name="location" value="{{ old('location') }}">
                                                <small class="text-muted">e.g., Warehouse A, Shelf B3</small>
                                                @error('location')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Pricing & Stock -->
                            <div class="col-md-4">
                                <div class="card border-0 bg-light mb-4">
                                    <div class="card-header bg-white border-0">
                                        <h5 class="mb-0">Pricing & Stock</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <label for="price" class="form-label">Selling Price *</label>
                                            <div class="input-group">
                                                <span class="input-group-text">₱</span>
                                                <input type="number" step="0.01" class="form-control @error('price') is-invalid @enderror" 
                                                       id="price" name="price" value="{{ old('price') }}" required min="0">
                                                @error('price')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="cost" class="form-label">Cost Price</label>
                                            <div class="input-group">
                                                <span class="input-group-text">₱</span>
                                                <input type="number" step="0.01" class="form-control @error('cost') is-invalid @enderror" 
                                                       id="cost" name="cost" value="{{ old('cost') }}" min="0">
                                                <small class="text-muted">Optional - for profit calculation</small>
                                                @error('cost')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="quantity" class="form-label">Current Quantity *</label>
                                            <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                                                   id="quantity" name="quantity" value="{{ old('quantity', 0) }}" required min="0">
                                            @error('quantity')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="reorder_level" class="form-label">Reorder Level *</label>
                                            <input type="number" class="form-control @error('reorder_level') is-invalid @enderror" 
                                                   id="reorder_level" name="reorder_level" value="{{ old('reorder_level', 10) }}" required min="0">
                                            <small class="text-muted">Alert when stock falls below this number</small>
                                            @error('reorder_level')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        
                        
                        <!-- Form Actions -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('inventory.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-times me-2"></i> Cancel
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i> Save Inventory Item
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-calculate SKU if empty
        const nameInput = document.getElementById('name');
        const skuInput = document.getElementById('sku');
        
        nameInput.addEventListener('blur', function() {
            if (!skuInput.value) {
                const name = this.value.toLowerCase().replace(/[^a-z0-9]/g, '-').replace(/-+/g, '-');
                const random = Math.floor(Math.random() * 10000);
                skuInput.value = `${name}-${random}`.substring(0, 50);
            }
        });

        // Set default expiry date to 1 year from now
        const expiryInput = document.getElementById('expiry_date');
        if (!expiryInput.value) {
            const oneYearLater = new Date();
            oneYearLater.setFullYear(oneYearLater.getFullYear() + 1);
            expiryInput.value = oneYearLater.toISOString().split('T')[0];
        }
    });
</script>
@endpush