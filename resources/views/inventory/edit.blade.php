@extends('layouts.app')

@section('title', 'Edit Inventory Item')

@section('content')
<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h1 class="h3 mb-0">Edit Inventory Item</h1>
                        <p class="mb-0 text-white-75">Update product information</p>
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
                    <form action="{{ route('inventory.update', $inventory->id) }}" method="POST" id="inventoryForm">
                        @csrf
                        @method('PUT')
                        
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
                                                       id="name" name="name" value="{{ old('name', $inventory->name) }}" required>
                                                @error('name')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label for="sku" class="form-label">SKU (Stock Keeping Unit) *</label>
                                                <input type="text" class="form-control @error('sku') is-invalid @enderror" 
                                                       id="sku" name="sku" value="{{ old('sku', $inventory->sku) }}" required>
                                                <small class="text-muted">Unique identifier for this product</small>
                                                @error('sku')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <div class="col-12 mb-3">
                                                <label for="description" class="form-label">Description</label>
                                                <textarea class="form-control @error('description') is-invalid @enderror" 
                                                          id="description" name="description" rows="3">{{ old('description', $inventory->description) }}</textarea>
                                                @error('description')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label for="category" class="form-label">Category *</label>
                                                <input type="text" class="form-control @error('category') is-invalid @enderror" 
                                                       id="category" name="category" value="{{ old('category', $inventory->category) }}" required 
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
                                                       id="location" name="location" value="{{ old('location', $inventory->location) }}">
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
                                                       id="price" name="price" value="{{ old('price', $inventory->price) }}" required min="0">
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
                                                       id="cost" name="cost" value="{{ old('cost', $inventory->cost) }}" min="0">
                                                <small class="text-muted">Optional - for profit calculation</small>
                                                @error('cost')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="quantity" class="form-label">Current Quantity *</label>
                                            <input type="number" class="form-control @error('quantity') is-invalid @enderror" 
                                                   id="quantity" name="quantity" value="{{ old('quantity', $inventory->quantity) }}" required min="0">
                                            @error('quantity')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="reorder_level" class="form-label">Reorder Level *</label>
                                            <input type="number" class="form-control @error('reorder_level') is-invalid @enderror" 
                                                   id="reorder_level" name="reorder_level" value="{{ old('reorder_level', $inventory->reorder_level) }}" required min="0">
                                            <small class="text-muted">Alert when stock falls below this number</small>
                                            @error('reorder_level')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="alert alert-info">
                                            <i class="fas fa-info-circle me-2"></i>
                                            <strong>Current Status:</strong> 
                                            <span class="status-badge {{ $inventory->status_badge }}">
                                                {{ ucfirst(str_replace('_', ' ', $inventory->status)) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Form Actions -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <a href="{{ route('inventory.index') }}" class="btn btn-outline-secondary me-3">
                                            <i class="fas fa-times me-2"></i> Cancel
                                        </a>
                                        <button type="button" class="btn btn-outline-danger" onclick="confirmDelete(event)">
                                            <i class="fas fa-trash me-2"></i> Delete
                                        </button>
                                    </div>
                                    <div>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save me-2"></i> Update Inventory Item
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    
                    <!-- Hidden Delete Form -->
                    <form id="deleteForm" action="{{ route('inventory.destroy', $inventory->id) }}" method="POST" style="display: none;">
                        @csrf
                        @method('DELETE')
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
        // Remove expiry date JavaScript since the field is removed
    });

    function confirmDelete(event) {
        event.preventDefault();
        if (confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
            document.getElementById('deleteForm').submit();
        }
    }
</script>
@endpush