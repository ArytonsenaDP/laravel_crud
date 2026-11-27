@extends('templates.layout')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <h1 class="mb-0 fs-3">Edit Product</h1>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-8">
                    <div class="card">
                        <form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="card-body">
                                @if ($errors->any())
                                    <div class="alert alert-danger" role="alert">
                                        <ul class="mb-0">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif
                                <div class="mb-3">
                                    <label for="name" class="form-label">Product Name</label>
                                    <input type="text" class="form-control" id="name" name="name"
                                           value="{{ old('name', $product->name) }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="price" class="form-label">Price</label>
                                    <input type="number" class="form-control" id="price" name="price"
                                           value="{{ old('price', $product->price) }}" min="0" step="0.01" required>
                                </div>
                                <div class="mb-3">
                                    <label for="stock" class="form-label">Stock</label>
                                    <input type="number" class="form-control" id="stock" name="stock"
                                           value="{{ old('stock', $product->stock) }}" min="0" required>
                                </div>
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control" id="description" name="description"
                                              required>{{ old('description', $product->description) }}</textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="image" class="form-label">Image (optional)</label>
                                    <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                    <div class="form-text">Leave empty to keep the current image.</div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Current image</label>
                                    <div>
                                        <img src="{{ str_starts_with($product->image, 'products/') ? asset('storage/' . $product->image) : asset(str_starts_with($product->image, 'assets/') ? $product->image : 'assets/images/product-placeholder.svg') }}"
                                             alt="{{ $product->name }}"
                                             class="img-thumbnail" style="max-width: 180px; max-height: 180px;">
                                    </div>
                                </div>
                            </div>
                            <div class="card-footer d-flex gap-2">
                                <button type="submit" class="btn btn-primary">Save changes</button>
                                <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
