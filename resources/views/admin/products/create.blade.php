@extends('admin.layout.masterLayout')

@section('title')
    Create Product
@endsection

@section('content')
    <x-content-title heading="Create Banner" />

    <br>

    <div class="col-md-10 mx-auto">
        <div class="card card-primary">
            <div class="card-header text-center">
                <h3>Add Product</h3>
            </div>

            <form action="{{ route("products.store") }}" method="POST" enctype="multipart/form-data" class="p-4">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label">Banner Name</label>
                        <input type="text" class="form-control" id="name" name="name"
                            placeholder="Enter banner name" value="{{ old('name') }}" required>
                        <span class="text-danger">@error('name') {{ $message }} @enderror</span>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="File" class="form-label">Banner Image</label>
                        <input type="file" name="image" class="form-control" id="File" required>
                        <span class="text-danger">@error('image') {{ $message }} @enderror</span>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="category_Name" class="form-label">Category</label>
                        @if (count($categories) > 0)
                            <select class="form-select form-control @error('category_id') is-invalid @enderror"
                                id="category_Name" name="category_id" required>
                                @forelse ($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @empty
                                @endforelse
                            </select>
                        @else
                            <a href="{{ route('categories.create') }}" class="btn btn-primary d-block">add category</a>
                        @endif
                        <span class="text-danger">@error('category_id') {{ $message }} @enderror</span>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="price" class="form-label">Price</label>
                        <input type="number" class="form-control" id="price" name="price"
                            placeholder="Enter price" value="{{ old('price') }}" required>
                        <span class="text-danger">@error('price') {{ $message }} @enderror</span>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select form-control @error('status') is-invalid @enderror" id="status"
                            name="status" required>
                            <option disabled selected>Select status</option>
                            <option value="1" {{ old('status') == 1 ? 'selected' : '' }}>Active</option>
                            <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Inactive</option>
                        </select>
                        <span class="text-danger">@error('status') {{ $message }} @enderror</span>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="stock" class="form-label">Stock</label>
                        <input type="number" class="form-control" id="stock" name="stock" placeholder="Enter stock"
                            value="{{ old('stock') }}" required>
                        <span class="text-danger">@error('stock') {{ $message }} @enderror</span>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12 mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4" placeholder="Enter description">{{ old('description') }}</textarea>
                        <span class="text-danger">@error('description') {{ $message }} @enderror</span>
                    </div>
                </div>

                <div class="text-end">
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <a href="{{ route('products.index') }}" class="btn btn-light border">Cancel</a>
                </div>

            </form>

        </div>
    </div>
@endsection
