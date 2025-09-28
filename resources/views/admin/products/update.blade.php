@extends('admin.layout.masterLayout')

@section('title')
    Update Products
@endsection

@section('content')
    <x-content-title heading="Update Banner" />

    <br>
    <div class="col-md-10 mx-auto">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="text-center">Update Products</h3>
            </div>

            <form action="{{ route('products.update', $product->id) }}" class="p-4" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label">Banner Name</label>
                        <input type="text" value="{{ old('name', $product->name) }}" class="form-control" id="name"
                            name="name" placeholder="Enter banner name" required>
                        <span class="text-danger">
                            @error('name')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="File" class="form-label">Banner Image</label>
                        <div class="custom-file">
                            <input type="file" name="image" class="custom-file-input" id="File">
                            <label class="custom-file-label" for="File">Choose file</label>
                            <span class="text-danger">
                                @error('image')
                                    {{ $message }}
                                @enderror
                            </span>
                        </div>
                        <small class="form-text text-muted">Current Image:
                            <img src="{{ asset('storage/' . $product->image) }}" alt="" class="img-fluid mt-2"
                                style="max-height: 40px;" />
                        </small>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="category_Name" class="form-label">Category</label>
                        <select class="form-select form-control" id="category_Name" name="category_id" required>
                            @forelse ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @empty
                                <option disabled>No categories found</option>
                            @endforelse
                        </select>
                        <span class="text-danger">
                            @error('category_id')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="price" class="form-label">Price</label>
                        <input type="number" value="{{ old('price', $product->price) }}" class="form-control"
                            id="price" name="price" placeholder="Enter price" required>
                        <span class="text-danger">
                            @error('price')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select form-control" id="status" name="status" required>
                            <option value="1" {{ old('status', $product->status) == 1 ? 'selected' : '' }}>Active
                            </option>
                            <option value="0" {{ old('status', $product->status) == 0 ? 'selected' : '' }}>Inactive
                            </option>
                        </select>
                        <span class="text-danger">
                            @error('status')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="stock" class="form-label">Stock</label>
                        <input type="number" class="form-control" id="stock" name="stock" placeholder="Enter stock"
                            value="{{ old('stock', $product->stock) }}" required>
                        <span class="text-danger">
                            @error('stock')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>
                </div>

                <div class="row">

                    <div class="col-md-12 mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4" placeholder="Enter description">{{ old('description', $product->description) }}</textarea>
                        <span class="text-danger">
                            @error('description')
                                {{ $message }}
                            @enderror
                        </span>
                    </div>

                </div>

                <div>
                    <button type="submit" class="btn btn-primary">Update</button> &nbsp; &nbsp;
                    <a href="{{ route('products.index') }}" class="btn btn-light border">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection
