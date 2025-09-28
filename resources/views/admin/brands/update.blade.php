@extends('admin.layout.masterLayout')

@section('title')
    Update Brands
@endsection


@section('content')

    <x-content-title heading="Update brands" />

    <br>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Update Brand</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route("brands.edit", 0) }}" method="POST">
                            @csrf
                            @method("PUT")
                            @csrf

                            <div class="mb-3">
                                <label for="brand_name" class="form-label">Brand Name</label>
                                <input type="text" value="name" name="brand_name" id="brand_name" class="form-control"
                                    placeholder="Enter brand name" required>
                            </div>


                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea name="brand_description" id="description" class="form-control" rows="3"
                                    placeholder="Enter description">Description</textarea>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">Update</button> &nbsp; &nbsp;
                                <a href="{{ route('brands.index') }}" class="btn btn-light border">Cancel</a>
                            </div>
                            
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
