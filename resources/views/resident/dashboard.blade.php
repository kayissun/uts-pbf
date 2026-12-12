@extends('layouts.resident') @section('title', 'Dashboard') @section('content')
<h4 class="mb-3">
    Dashboard Penduduk</h4>
<div class="row g-3">
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h3>{{ $counts['all'] }}</h3>Semua Surat
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h3>{{ $counts['pending'] }}</h3>Menunggu
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center">
            <div class="card-body">
                <h3>{{ $counts['completed'] }}</h3>Selesai
            </div>
        </div>
    </div>
</div>
<div class="card mt-4">
    <div class="card-header">Pengajuan Terbaru</div>
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Referensi</th>
                    <th>Surat</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($letters as $letter)
                    <tr>
                        <td>{{ $letter->reference }}</td>
                        <td>{{ $letter->title }}</td>
                        <td>{{ $letter->status }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
