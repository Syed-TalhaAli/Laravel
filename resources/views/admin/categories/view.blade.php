@extends('admin.layout.masterLayout')

@section('title')
    View Categories
@endsection

@section('content')
    <x-content-title heading="View Category" />

    <div class="container mt-5">
        <div class="col-md-8 mx-auto">
            <div class="content p-4 bg-light rounded shadow-sm">
                <h4 class="text-primary mb-4">Category Details</h4>

                <table class="table table-bordered">
                    <tr>
                        <th>Name</th>
                        <td><strong>{{ $category->name }}</strong></td>
                    </tr>
                    <tr>
                        <th>Description</th>
                        <td><strong>{{ $category->description }}</strong></td>
                    </tr>
                </table>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <a href="{{ route('categories.index') }}" class="btn btn-outline-primary w-100">Back</a>
                    </div>
                    <div class="col-md-6">
                        <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-primary w-100">Edit Category</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
