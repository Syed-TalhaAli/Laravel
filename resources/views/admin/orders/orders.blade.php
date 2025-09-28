@extends('admin.layout.masterLayout')

@section('title')
    User Orders
@endsection

@section('content')
    <x-content-title heading="User Orders" />

    <div class="card-body">
        <table id="example2" class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>User Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Order Type</th> {{-- Logo, Banner, Screen Overlay --}}
                    <th>Payment Type</th>
                    <th>Is Paid</th>
                    <th>Total Amount</th>
                    <th>Order Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>001</td>
                    <td>Hasnain Ali</td>
                    <td>hasnain@example.com</td>
                    <td>0312-3456789</td>
                    <td>Logo</td>
                    <td>PayPal</td>
                    <td><span class="badge bg-success">Yes</span></td>
                    <td>$30</td>
                    <td>2025-07-15</td>
                    <td><span class="badge bg-warning text-dark">Pending</span></td>
                    <td>
                        <a href="{{ route("orders.view") }}" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>

                        <form action="#" method="POST" class="d-inline"
                            onsubmit="return confirm('Are you sure you want to delete this order?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            </tbody>

            <tfoot>
                <tr>
                    <td colspan="11">
                        <strong>Total Orders:</strong> <i class="fas fa-shopping-cart"></i> <strong>1</strong>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
@endsection
