@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
    <h4 class="mb-4">Dashboard</h4>
    <div class="row g-3">
        @foreach (['Penduduk' => $stats['residents'], 'Pengajuan' => $stats['letters'], 'Menunggu' => $stats['pending'], 'Selesai' => $stats['completed'], 'User' => $stats['users'], 'Template' => $stats['templates']] as $label => $value)
            <div class="col-md-4 col-lg-2">
                <div class="card">
                    <div class="card-body text-center">
                        <h3>{{ $value }}</h3><span>{{ $label }}</span>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="row mt-4 g-3">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">Aktivitas Terbaru</div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Nomor</th>
                                <th>Pemohon</th>
                                <th>Surat</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recent as $letter)
                                <tr>
                                    <td>{{ $letter->reference }}</td>
                                    <td>{{ $letter->resident->name }}</td>
                                    <td>{{ $letter->title }}</td>
                                    <td><span class="badge bg-label-primary">{{ $letter->status }}</span></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">Grafik Status Surat</div>
                <div class="card-body">
                    @foreach ($chart as $status => $total)
                        <div class="d-flex justify-content-between mb-2"><span
                                class="text-capitalize">{{ $status }}</span><strong>{{ $total }}</strong></div>
                        <div class="progress mb-3">
                            <div class="progress-bar"
                                style="width:{{ $stats['letters'] ? ($total / $stats['letters']) * 100 : 0 }}%"></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
