@extends('admin.layout.masterLayout')

@section('title')
    Users
@endsection

@section('content')
    <x-content-title heading="Users" />

    {{-- <div class="card-header bg-white">
        <a href="{{ route("users.create") }}" style="float: right">
            <button type="button" class="btn btn-primary"> <i class="fa-solid fa-plus"></i> &nbsp;Create User
            </button>
        </a>
    </div> --}}

    <div class="card-body">
        <table id="example2" class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NAME</th>
                    <th>EMAIL</th>
                    <th>ROLE</th>
                    <th>CREATED AT</th>
                    <th>ACTION</th>
                </tr>
            </thead>

            <tbody>
                @if ($users->count() > 0)
                    @foreach ($users as $user)
                        <tr>
                            <td>{{ $user->id }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ ucfirst($user->role) }}</td>
                            <td>{{ $user->created_at->format('d M, Y') }}</td>
                            <td>
                                <form action="{{ route('users.delete', $user->id) }}" method="POST" style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this user?');">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="8" class="text-center">No users found.</td>
                    </tr>
                @endif
            </tbody>
            <tr>
                <td colspan="8">
                    <div class="d-flex justify-content-center">
                        {!! $users->links('pagination::bootstrap-5') !!}
                    </div>
                </td>
            </tr>

            @if (count($users))
                <tfoot>
                    <tr>
                        <td colspan="8">
                            <strong>Total Users</strong> &nbsp;
                            <i class="fas fa-user"></i> &nbsp; <strong>{{ $users->count() }}</strong>
                        </td>
                    </tr>
                </tfoot>
            @endif
        </table>
    </div>
@endsection
