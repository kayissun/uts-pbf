@extends('layouts.admin') @section('title', 'Roles') @section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Roles</h4><a class="btn btn-primary" href="{{ route('roles.create') }}">Tambah</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Jumlah User</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($roles as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->users_count }}</td>
                        <td><a class="btn btn-sm btn-warning" href="{{ route('roles.edit', $item) }}">Edit</a>
                            <form class="d-inline" method="POST" action="{{ route('roles.destroy', $item) }}"
                                onsubmit="return confirm('Hapus data?')">@csrf @method('DELETE')<button
                                    class="btn btn-sm btn-danger">Hapus</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>{{ $roles->links() }}
@endsection
