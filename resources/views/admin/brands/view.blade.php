@extends('admin.layout.masterLayout')

@section('title')
    View Brands
@endsection

@section('content')

   <x-content-title heading="view brands" />

    <br><br>
    <div class="container mt-5">
        <div class="col-md-8 mx-auto">
            <div class="content p-4 bg-light rounded shadow-sm">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="text-secondary">Brand: <span class="fw-bold">name</span></h4>
                    </div>
                </div>
                <hr>
                <h4 class="text-secondary">Brand Description: <span class="fw-bold">description</span></h4>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <a href="{{ route('brands.index') }}" class="btn btn-outline-primary w-100">Back</a>
                    </div>
                    <div class="col-md-6">
                        <a href="{{ route('brands.edit',0) }}" class="btn btn-primary w-100">Edit Category</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
