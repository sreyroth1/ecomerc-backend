@extends('layouts.admin')

@section('content')
<div class="container" style="max-width: 600px;">
    <div class="mb-4">
        <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-secondary">&larr; Back to List</a>
    </div>

    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">Edit Category</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="mb-3">
                    <label for="name" class="form-label">Category Name</label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $category->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-dark">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection