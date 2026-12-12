@extends('layouts.resident') @section('title', 'Surat Saya') @section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Surat Saya</h4><a class="btn btn-primary" href="{{ route('resident.letters.create') }}">Ajukan Surat</a>
</div>
<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Referensi</th>
                    <th>Jenis Surat</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($letters as $letter)
                    <tr>
                        <td>{{ $letter->reference }}</td>
                        <td>{{ $letter->title }}</td>
                        <td>{{ $letter->status }}</td>
                        <td>{{ $letter->created_at->format('d/m/Y') }}</td>
                        <td>
                            @if ($letter->status === 'completed')
                                <a class="btn btn-sm btn-primary" target="_blank"
                                    href="{{ route('resident.letters.print', $letter) }}">Cetak</a>
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>{{ $letters->links() }}
@endsection
