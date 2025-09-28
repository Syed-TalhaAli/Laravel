@extends('admin.layout.masterLayout')

@section('title')
    Categories
@endsection

@section('content')
    <x-content-title heading="Categories" />

    @if (session('success') || session('error'))
        <x-alert message="{{ session('success') ?? session('error') }}" />
    @endif

    <div class="card-body">

        <div class="card-header bg-white">
            <a href="{{ route('categories.create') }}" style="float: right">
                <button type="button" class="btn btn-primary"> <i class="fa-solid fa-plus"></i> &nbsp;Create</button>
            </a>
        </div>

        <table id="example2" class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Category Name</th>
                    <th>Category Description</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>

                @forelse ($categories as $category)
                    <tr>
                        <td>{{ $category->id }}</td>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->description }}</td>
                        <td>
                            <a href="{{ route('categories.edit', $category->id) }}">
                                <button type="button" class="btn btn-primary btn-sm"> <i class="fas fa-edit"></i></button>
                            </a>
                            <a href="{{ route('categories.show', $category->id) }}">
                                <button type="button" class="btn btn-primary btn-sm"><i class="fas fa-eye"></i></button>
                            </a>
                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Are you sure you want to delete this category?');">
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
                        <td colspan="4" class="text-center">No categories found.</td>
                    </tr>
                @endforelse

            </tbody>

            @if ($categories->count() > 0)
                <tfoot>
                    <tr>
                        <td colspan="3">
                            <strong>Total Categories</strong> &nbsp;
                            <i class="fas fa-list"></i> &nbsp; <strong>{{ $categories->count() }}</strong>
                        </td>
                    </tr>
                </tfoot>
            @endif

        </table>
    </div>
@endsection
c
