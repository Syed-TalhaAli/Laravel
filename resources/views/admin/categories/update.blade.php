@extends('admin.layout.masterLayout')

@section('title')
    Update Categories
@endsection

@section('content')
    <x-content-title heading="Update Category" />

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Update Category</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('categories.update', $category->id) }}" method="POST">
                            @csrf
                            @method("PUT")

                            <div class="mb-3">
                                <label for="category_name" class="form-label">Category Name</label>
                                <input type="text" name="name" id="category_name" class="form-control"
                                    placeholder="Enter category name" value="{{ $category->name }}" required>
                                <span class="text-danger">@error('name') {{ $message }} @enderror</span>
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea name="description" id="description" class="form-control" rows="3"
                                    placeholder="Enter description">{{ $category->description }}</textarea>
                                <span class="text-danger">@error('description') {{ $message }} @enderror</span>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">Update</button> &nbsp;&nbsp;
                                <a href="{{ route('categories.index') }}" class="btn btn-light border">Cancel</a>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
