@extends('admin.layout.masterLayout')

@section('title')
    Brands
@endsection

@section('content')
    <x-content-title heading="Brands" />


    <div class="card-body">

        <div class="card-header bg-white">
            <a href="{{ route('brands.create') }}" style="float: right">
                <button type="button" class="btn btn-primary"> <i class="fa-solid fa-plus"></i> &nbsp;Create</button>
            </a>
        </div>

        <table id="example2" class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>BRAND NAME</th>
                    <th>BRAND DESCRIPTION</th>
                    <th>ACTION</th>
                </tr>
            </thead>
            <tbody>

                <tr>
                    <td>1</td>
                    <td>google</td>
                    <td>
                        DESCRIPTION
                    </td>
                    <td>

                        <a href="{{ route('brands.edit', 0) }}">
                            <button type="button" class="btn btn-primary btn-sm"> <i class="fas fa-edit"></i></button>
                        </a>

                        <a href="{{ route('brands.show', 0) }}">
                            <button type="button" class="btn btn-primary btn-sm"><i class="fas fa-eye"></i></button>
                        </a>

                        <form action="{{ route("brands.destroy",0) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Are you sure you want to delete this brand?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>

                    </td>
                </tr>

            </tbody>

            <tfoot>
                <tr>
                    <td colspan="8">
                        <strong>Total Brands</strong> &nbsp;
                        <i class="fas fa-building"></i> &nbsp; <strong>1</strong>
                    </td>
                </tr>
            </tfoot>

        </table>
    </div>
@endsection
