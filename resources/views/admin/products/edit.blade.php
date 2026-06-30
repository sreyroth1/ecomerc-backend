@extends('layouts.admin')

@section('content')
<div class="container" style="max-width: 700px;">
    <div class="mb-4"><a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-secondary">&larr; Back</a></div>

    <div class="card shadow">
        <div class="card-header bg-warning text-dark"><h4>Edit Product</h4></div>
        <div class="card-body">
            <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label class="form-label">Product Name</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Price ($)</label>
                        <input type="number" step="0.01" name="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $product->price) }}" required>
                        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Category</label>
                        <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Update Image (Leave blank to keep original)</label>
                    <input type="file" name="image" class="form-control mb-2 @error('image') is-invalid @enderror">
                    @if($product->image)
                        <div class="text-muted small">Current image:</div>
                        <img src="{{ asset('storage/' . $product->image) }}" style="width: 100px; height: 100px; object-fit: cover;" class="rounded border mt-1">
                    @endif
                    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="d-grid"><button type="submit" class="btn btn-dark">Update Product Details</button></div>
            </form>
        </div>
    </div>
</div>
@endsection