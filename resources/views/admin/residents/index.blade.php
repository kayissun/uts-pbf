@extends('layouts.admin') @section('title', 'Penduduk') @section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Data Penduduk</h4><a class="btn btn-primary" href="{{ route('penduduk.create') }}">Tambah</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>NIK</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Telepon</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($residents as $item)
                    <tr>
                        <td>{{ $item->nik }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->address }}</td>
                        <td>{{ $item->phone }}</td>
                        <td><a class="btn btn-sm btn-warning" href="{{ route('penduduk.edit', $item) }}">Edit</a>
                            <form class="d-inline" method="POST" action="{{ route('penduduk.destroy', $item) }}"
                                onsubmit="return confirm('Hapus data?')">@csrf @method('DELETE')<button
                                    class="btn btn-sm btn-danger">Hapus</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>{{ $residents->links() }}
@endsection
