@extends('admin.layout.masterLayout')

@section('title')
    Products
@endsection

@section('content')
    <x-content-title heading="Products" />

    @if (session('success') || session('error'))
        <x-alert message="{{ session('success') ?? session('error') }}" />
    @endif

    <div class="card-body">

        <div class="card-header bg-white">
            <a href="{{ route('products.create') }}" style="float: right">
                <button type="button" class="btn btn-primary">
                    <i class="fa-solid fa-plus"></i> &nbsp;Add Products
                </button>
            </a>
        </div>

        <table id="example2" class="table table-bordered table-hover">

            <thead>

                <tr>
                    <th>ID</th>
                    <th>BANNER IMAGE</th>
                    <th>BANNER TITLE</th>
                    <th>CATEGORY</th>
                    <th>PRICE</th>
                    <th>STATUS</th>
                    <th>STOCK</th>
                    <th>DESCRIPTION</th>
                    <th>ACTION</th>
                </tr>

            </thead>

            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>
                            <img src="{{ asset('storage/' . $product->image) }}" alt="Product Image" width="50"
                                height="50" style="border-radius: 50%;">
                        </td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category->name ?? 'N/A' }}</td>
                        <td>${{ number_format($product->price, 2) }}</td>
                        <td>{{ $product->status ? 'Active' : 'Inactive' }}</td>
                        <td>{{ $product->stock }}</td>
                        <td>{{ Str::limit($product->description, 50) . '...' }}</td>
                        <td>
                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="{{ route('products.show', $product->id) }}">
                                <button type="button" class="btn btn-primary btn-sm"><i class="fas fa-eye"></i></button>
                            </a>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Are you sure you want to delete this product?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">No products found.</td>
                    </tr>
                @endforelse
            </tbody>

            {{-- <tr>
                <td colspan="8">
                    <div class="d-flex justify-content-center">
                        {!! $users->links('pagination::bootstrap-5') !!}
                    </div>
                </td>
            </tr> --}}

            @if ($products->count() > 0)
                <tfoot>
                    <tr>
                        <td colspan="7">
                            <strong>Total Products</strong> &nbsp;
                            <i class="fas fa-image"></i> &nbsp; <strong>{{ $products->count() }}</strong>
                        </td>
                    </tr>
                </tfoot>
            @endif

        </table>
    </div>
@endsection
