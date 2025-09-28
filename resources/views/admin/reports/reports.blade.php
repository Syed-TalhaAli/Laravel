@extends('admin.layout.masterLayout')

@section('title')
    Product Stock Report
@endsection

@section('content')
    <x-content-title heading="Product Stock Reports" />

    <div class="card">
        <div class="card-body">
            <table id="stockReport" class="table table-bordered table-hover">
                <thead class="bg-dark text-white">
                    <tr>
                        <th>ID</th>
                        <th>Product</th>
                        <th>Category</th>
                        <th>SKU</th>
                        <th>Stock Quantity</th>
                        <th>Unit Price</th>
                        <th>Total Value</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>101</td>
                        <td>Gaming Mouse</td>
                        <td>Accessories</td>
                        <td>GMX-001</td>
                        <td>20</td>
                        <td>$25</td>
                        <td>$500</td>
                        <td><span class="badge bg-success">In Stock</span></td>
                    </tr>
                    <tr>
                        <td>102</td>
                        <td>RGB Headset</td>
                        <td>Audio</td>
                        <td>HS-RGB</td>
                        <td>2</td>
                        <td>$45</td>
                        <td>$90</td>
                        <td><span class="badge bg-warning text-dark">Low Stock</span></td>
                    </tr>
                    <tr>
                        <td>103</td>
                        <td>LED Keyboard</td>
                        <td>Accessories</td>
                        <td>KBD-LED</td>
                        <td>0</td>
                        <td>$30</td>
                        <td>$0</td>
                        <td><span class="badge bg-danger">Out of Stock</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
