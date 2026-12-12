@extends('layouts.resident') @section('title', 'Pengajuan Surat') @section('content')
<div class="card">
    <div class="card-body">
        <h4 class="mb-3">Pengajuan Surat</h4>
        <div class="row">
            <div class="col-lg-4 mb-4">
                <div class="card border h-100">
                    <div class="card-body">
                        <h5 class="card-title mb-1">Profil Penduduk</h5>
                        <p class="text-muted small mb-3">Data ini otomatis digunakan pada surat yang diajukan.</p>
                        <dl class="row mb-0 small">
                            <dt class="col-5">NIK</dt>
                            <dd class="col-7 text-break">{{ $resident->nik }}</dd>

                            <dt class="col-5">Nama</dt>
                            <dd class="col-7">{{ $resident->name }}</dd>

                            <dt class="col-5">Jenis Kelamin</dt>
                            <dd class="col-7">{{ $resident->gender === 'L' ? 'Laki-laki' : ($resident->gender === 'P' ? 'Perempuan' : '-') }}</dd>

                            <dt class="col-5">Tempat/Tgl Lahir</dt>
                            <dd class="col-7">
                                {{ $resident->birth_place ?: '-' }}@if ($resident->birth_date), {{ $resident->birth_date->locale('id')->isoFormat('D MMMM Y') }}@endif
                            </dd>

                            <dt class="col-5">Agama</dt>
                            <dd class="col-7">{{ $resident->religion ?: '-' }}</dd>

                            <dt class="col-5">Pekerjaan</dt>
                            <dd class="col-7">{{ $resident->occupation ?: '-' }}</dd>

                            <dt class="col-5">Pendidikan</dt>
                            <dd class="col-7">{{ $resident->education ?: '-' }}</dd>

                            <dt class="col-5">Status Pernikahan</dt>
                            <dd class="col-7">{{ $resident->marital_status ?: '-' }}</dd>

                            <dt class="col-5">RT/RW</dt>
                            <dd class="col-7 mb-0">{{ $resident->rt ?: '-' }} / {{ $resident->rw ?: '-' }}</dd>

                            <dt class="col-5">Alamat</dt>
                            <dd class="col-7">{{ $resident->address ?: '-' }}</dd>

                            <dt class="col-5 mb-0">Telepon</dt>
                            <dd class="col-7 mb-0">{{ $resident->phone ?: '-' }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <form method="POST" action="{{ route('resident.letters.store') }}">@csrf
                    <div class="mb-3"><label class="form-label">Jenis Surat</label><select class="form-select"
                            name="letter_template_id" required>
                            <option value="">-- Pilih Surat --</option>
                            @foreach ($templates as $template)
                                <option id="template-{{ $template->id }}" value="{{ $template->id }}" @selected(old('letter_template_id') == $template->id)>{{ $template->name }}
                                </option>
                            @endforeach
                        </select></div>
                    <div class="mb-3"><label class="form-label">Keperluan</label><input class="form-control" name="keperluan"
                            value="{{ old('keperluan') }}">
                    </div>
                    <button class="btn btn-primary">Kirim Pengajuan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
