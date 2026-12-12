@extends('layouts.admin') @section('title', 'Surat Masuk') @section('content')
<h4 class="mb-3">
    Surat Masuk</h4>
<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Referensi</th>
                    <th>Pemohon</th>
                    <th>Jenis Surat</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($letters as $item)
                    <tr>
                        <td>{{ $item->reference }}</td>
                        <td>{{ $item->resident->name }}</td>
                        <td>{{ $item->title }}</td>
                        <td><span class="badge bg-label-primary">{{ $item->status }}</span></td>
                        <td><a class="btn btn-sm btn-info" href="{{ route('letters.show', $item) }}">Detail</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>{{ $letters->links() }}
@endsection
