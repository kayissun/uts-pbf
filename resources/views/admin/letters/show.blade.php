@extends('layouts.admin') @section('title', 'Detail Surat') @section('content')
<div class="card">
    <div class="card-body">
        <h4>Detail Surat</h4>
        <dl class="row">
            <dt class="col-sm-3">Referensi</dt>
            <dd class="col-sm-9">{{ $letter->reference }}</dd>
            <dt class="col-sm-3">Pemohon</dt>
            <dd class="col-sm-9">{{ $letter->resident->name }} - {{ $letter->resident->nik }}</dd>
            <dt class="col-sm-3">Jenis Surat</dt>
            <dd class="col-sm-9">{{ $letter->title }}</dd>
            <dt class="col-sm-3">Data Pengajuan</dt>
            <dd class="col-sm-9">
                <pre>{{ json_encode($letter->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
            </dd>
        </dl>
        <form method="POST" action="{{ route('letters.status', $letter) }}">@csrf
            <div class="row">
                <div class="col-md-4 mb-3"><label>Status</label><select class="form-select" name="status">
                        <option value="pending" @selected($letter->status == 'pending')>Menunggu</option>
                        <option value="approved" @selected($letter->status == 'approved')>Disetujui</option>
                        <option value="rejected" @selected($letter->status == 'rejected')>Ditolak</option>
                        <option value="completed" @selected($letter->status == 'completed')>Selesai</option>
                    </select></div>
                <div class="col-md-5 mb-3"><label>Nomor Surat</label><input class="form-control" name="letter_number"
                        value="{{ $letter->letter_number }}"></div>
                <div class="col-md-3 mb-3"><label>&nbsp;</label><button
                        class="btn btn-primary d-block">Perbarui</button></div>
            </div>
        </form>
        <a class="btn btn-secondary" href="{{ route('letters.incoming') }}">Kembali</a>
    </div>
</div>
@endsection
