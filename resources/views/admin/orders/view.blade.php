@extends('admin.layout.masterLayout')

@section('title')
    Order #554
@endsection

@section('content')
    <x-content-title heading="Order Details - #554" />

    <div class="card shadow border-0 mt-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Order Information</h5>
        </div>

        <div class="card-body">
            <div class="row mb-4">
                <div class="col-md-6">
                    <h6 class="text-muted">Customer Info</h6>
                    <p><strong>Name:</strong> John Doe</p>
                    <p><strong>Email:</strong> john.doe@example.com</p>
                    <p><strong>Phone:</strong> 0321765939</p>
                </div>

                <div class="col-md-6">
                    <h6 class="text-muted">Order Info</h6>
                    <p><strong>Order Type:</strong> Logo</p>
                    <p><strong>Payment Type:</strong> PayPal</p>
                    <p><strong>Total Amount:</strong> $45</p>
                    <p><strong>Paid:</strong> <span class="badge bg-success">Yes</span></p>
                    <p><strong>Status:</strong> <span class="badge bg-info">In Progress</span></p>
                </div>
            </div>

            <div class="mb-3">
                <h6 class="text-muted">Customer Notes</h6>
                <p>Please use blue and red theme for the logo. Deliver in PNG and SVG format.</p>
            </div>

            <div class="d-flex justify-content-end">
                <a href="{{ route('order.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Orders
                </a>
            </div>
        </div>
    </div>
@endsection
