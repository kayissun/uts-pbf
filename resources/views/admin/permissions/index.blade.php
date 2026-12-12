@extends('layouts.admin') @section('title', 'Permissions') @section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Permissions</h4><a class="btn btn-primary" href="{{ route('permissions.create') }}">Tambah</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($permissions as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td><a class="btn btn-sm btn-warning" href="{{ route('permissions.edit', $item) }}">Edit</a>
                            <form class="d-inline" method="POST" action="{{ route('permissions.destroy', $item) }}"
                                onsubmit="return confirm('Hapus data?')">@csrf @method('DELETE')<button
                                    class="btn btn-sm btn-danger">Hapus</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>{{ $permissions->links() }}
@endsection
