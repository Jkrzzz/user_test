@extends('layouts.app')
@section('content')
    <div class="my-3 d-flex justify-content-end">
        <a href="{{ route('user.create') }}" class="btn btn-primary">+ Create</a>
    </div>
    <table id="myTable" class="display responsive nowrap" style="width:100%">
        <thead>
            <tr>
                <th>User ID</th>
                <th>Username</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->user_id }}</td>
                    <td>{{ $user->username }}</td>
                    <td>
                        <a href="{{ route('user.edit', $user->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('user.destroy', $user->id) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Are you sure to delete this user?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
@section('script')
    <script>
        // The DataTables function is now available globally as 'DataTable'
        let table = new DataTable('#myTable', {
            responsive: true // This will now work correctly
        });
    </script>
@endsection
