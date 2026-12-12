@extends('layouts.admin') @section('title', 'Surat Selesai') @section('content')
<h4 class="mb-3">
    Surat Selesai</h4>
<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nomor Surat</th>
                    <th>Pemohon</th>
                    <th>Jenis Surat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($letters as $item)
                    <tr>
                        <td>{{ $item->letter_number ?? $item->reference }}</td>
                        <td>{{ $item->resident->name }}</td>
                        <td>{{ $item->title }}</td>
                        <td><a class="btn btn-sm btn-primary" target="_blank"
                                href="{{ route('letters.print', $item) }}">Cetak</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>{{ $letters->links() }}
@endsection
