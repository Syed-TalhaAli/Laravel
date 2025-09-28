@extends('admin.layout.masterLayout')

@section('title')
    View Product
@endsection

@section('content')
    <x-content-title heading="View Product" />

    <div class="container mt-5">
        <div class="col-md-10 mx-auto">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h3 class="text-center text-primary">Product Details</h3>
                </div>

                <div class="card-body">
                    <table class="table table-bordered table-striped">
                        <tbody>
                            <tr>
                                <th width="30%">Product Title</th>
                                <td>{{ $product->name }}</td>
                            </tr>
                            <tr>
                                <th>Category</th>
                                <td>{{ $product->category->name }}</td>
                            </tr>
                            <tr>
                                <th>Price</th>
                                <td>${{ $product->price }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td>
                                    <span class="badge bg-success">{{ $product->status == 1 ? 'Active' : 'Inactive' }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th>Stock</th>
                                <td>{{ $product->stock }}</td>
                            </tr>
                            <tr>
                                <th>Description</th>
                                <td>{{ $product->description }}</td>
                            </tr>
                            <tr>
                                <th>Product Image</th>
                                <td>
                                    <img src="{{ asset('storage/' . $product->image) }}" width="100" class="img-thumbnail" />
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <a href="{{ route('products.index') }}" class="btn btn-outline-primary w-100">Back</a>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary w-100">Edit Product</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
