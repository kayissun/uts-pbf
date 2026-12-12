@extends('layouts.admin') @section('title', 'Master Surat') @section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Master Surat</h4><a class="btn btn-primary" href="{{ route('template-surat.create') }}">Tambah</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Status</th>
                    <th>Slug</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($templates as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td><span class="badge bg-label-primary">{{ $item->status }}</span></td>
                        <td>{{ $item->slug }}</td>
                        <td><a class="btn btn-sm btn-warning" href="{{ route('template-surat.edit', $item) }}">Edit</a>
                            <form class="d-inline" method="POST" action="{{ route('template-surat.destroy', $item) }}"
                                onsubmit="return confirm('Hapus data?')">@csrf @method('DELETE')<button
                                    class="btn btn-sm btn-danger">Hapus</button></form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>{{ $templates->links() }}
@endsection
