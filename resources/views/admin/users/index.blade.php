@extends('layouts.admin') @section('title', 'Users') @section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Users</h4><a class="btn btn-primary" href="{{ route('users.create') }}">Tambah</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($users as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->email }}</td>
                        <td>{{ $item->roles->pluck('name')->join(', ') ?: '-' }}</td>
                        <td><a class="btn btn-sm btn-warning" href="{{ route('users.edit', $item) }}">Edit</a>
                            <form class="d-inline" method="POST" action="{{ route('users.destroy', $item) }}"
                                onsubmit="return confirm('Hapus data?')">@csrf @method('DELETE')<button
                                    class="btn btn-sm btn-danger">Hapus</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>{{ $users->links() }}
@endsection
