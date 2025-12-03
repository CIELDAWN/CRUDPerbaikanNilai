@extends('layouts.app')

@section('title', 'Create Product')

@section('content')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
        <h2 style="color: #f5576c;">Create New Product</h2>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">← Back to List</a>
    </div>

    @if($errors->any())
        <div class="alert alert-error">
            <strong>Validation Errors:</strong>
            <ul class="error-list">
                @foreach($errors->all() as $error)
                    <li>• {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <div class="form-group">
            <label for="name">Product Name *</label>
            <input 
                type="text" 
                class="form-control" 
                id="name" 
                name="name" 
                value="{{ old('name') }}" 
                required
                placeholder="Enter product name"
            >
        </div>

        <div class="form-group">
            <label for="category">Category</label>
            <input 
                type="text" 
                class="form-control" 
                id="category" 
                name="category" 
                value="{{ old('category') }}"
                placeholder="Enter product category"
            >
        </div>

        <div class="form-group">
            <label for="price">Price (Rp) *</label>
            <input 
                type="number" 
                class="form-control" 
                id="price" 
                name="price" 
                value="{{ old('price') }}" 
                step="0.01"
                min="0"
                required
                placeholder="Enter price"
            >
        </div>

        <div class="form-group">
            <label for="stock">Stock *</label>
            <input 
                type="number" 
                class="form-control" 
                id="stock" 
                name="stock" 
                value="{{ old('stock', 0) }}" 
                min="0"
                required
                placeholder="Enter stock quantity"
            >
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea 
                class="form-control" 
                id="description" 
                name="description"
                placeholder="Enter product description"
            >{{ old('description') }}</textarea>
        </div>

        <div style="display: flex; gap: 10px; margin-top: 30px;">
            <button type="submit" class="btn btn-success">✓ Create Product</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection