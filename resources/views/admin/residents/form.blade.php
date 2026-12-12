@extends('layouts.admin') @section('title', 'Penduduk') @section('content')
@php
    $religions = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
    $occupations = [
        'Belum/Tidak Bekerja',
        'Pelajar/Mahasiswa',
        'Ibu Rumah Tangga',
        'Petani',
        'Nelayan',
        'Peternak',
        'Buruh',
        'Karyawan Swasta',
        'Karyawan BUMN',
        'PNS',
        'TNI/Polri',
        'Guru',
        'Dosen',
        'Tenaga Kesehatan',
        'Pedagang',
        'Wiraswasta',
        'Sopir',
        'Tukang',
        'Pensiunan',
        'Lainnya',
    ];
    $educations = [
        'Tidak/Belum Sekolah',
        'SD/Sederajat',
        'SMP/Sederajat',
        'SMA/SMK/Sederajat',
        'D1',
        'D2',
        'D3',
        'D4/S1',
        'S2',
        'S3',
    ];
    $maritalStatuses = ['Belum Menikah', 'Menikah', 'Cerai Hidup', 'Cerai Mati'];

    $currentReligion = old('religion', $resident->religion ?? '');
    $currentOccupation = old('occupation', $resident->occupation ?? '');
    $currentEducation = old('education', $resident->education ?? '');
    $currentMaritalStatus = old('marital_status', $resident->marital_status ?? '');
@endphp
<div class="card">
    <div class="card-body">
        <h4>{{ isset($resident) ? 'Edit' : 'Tambah' }} Penduduk</h4>
        <form method="POST" action="{{ isset($resident) ? route('penduduk.update', $resident) : route('penduduk.store') }}">
            @csrf @if (isset($resident))
                @method('PUT')
            @endif
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">NIK</label><input class="form-control" name="nik"
                        maxlength="16" value="{{ old('nik', $resident->nik ?? '') }}" required></div>
                <div class="col-md-6 mb-3"><label class="form-label">Nama</label><input class="form-control"
                        name="name" value="{{ old('name', $resident->name ?? '') }}" required></div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3"><label class="form-label">Password</label><input class="form-control"
                        type="password" name="password" @unless (isset($resident))required @endunless></div>
                <div class="col-md-4 mb-3"><label class="form-label">Jenis Kelamin</label><select class="form-select"
                        name="gender">
                        <option value="L" @selected(old('gender', $resident->gender ?? '') == 'L')>Laki-laki</option>
                        <option value="P" @selected(old('gender', $resident->gender ?? '') == 'P')>Perempuan</option>
                    </select></div>
                <div class="col-md-4 mb-3"><label class="form-label">Tanggal Lahir</label><input class="form-control"
                        type="date" name="birth_date"
                        value="{{ old('birth_date', isset($resident) ? $resident->birth_date->format('Y-m-d') : '') }}"
                        required></div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3"><label class="form-label">Tempat Lahir</label><input class="form-control"
                        name="birth_place" value="{{ old('birth_place', $resident->birth_place ?? '') }}" required></div>
                <div class="col-md-4 mb-3"><label class="form-label">Agama</label><select class="form-select"
                        name="religion" required>
                        <option value="">-- Pilih Agama --</option>
                        @foreach ($religions as $religion)
                            <option value="{{ $religion }}" @selected($currentReligion === $religion)>{{ $religion }}</option>
                        @endforeach
                        @if ($currentReligion && !in_array($currentReligion, $religions))
                            <option value="{{ $currentReligion }}" selected>{{ $currentReligion }}</option>
                        @endif
                    </select></div>
                <div class="col-md-4 mb-3"><label class="form-label">Pekerjaan</label><select class="form-select"
                        name="occupation" required>
                        <option value="">-- Pilih Pekerjaan --</option>
                        @foreach ($occupations as $occupation)
                            <option value="{{ $occupation }}" @selected($currentOccupation === $occupation)>{{ $occupation }}</option>
                        @endforeach
                        @if ($currentOccupation && !in_array($currentOccupation, $occupations))
                            <option value="{{ $currentOccupation }}" selected>{{ $currentOccupation }}</option>
                        @endif
                    </select></div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3"><label class="form-label">Pendidikan</label><select class="form-select"
                        name="education" required>
                        <option value="">-- Pilih Pendidikan --</option>
                        @foreach ($educations as $education)
                            <option value="{{ $education }}" @selected($currentEducation === $education)>{{ $education }}</option>
                        @endforeach
                        @if ($currentEducation && !in_array($currentEducation, $educations))
                            <option value="{{ $currentEducation }}" selected>{{ $currentEducation }}</option>
                        @endif
                    </select></div>
                <div class="col-md-4 mb-3"><label class="form-label">Status Pernikahan</label><select class="form-select"
                        name="marital_status" required>
                        <option value="">-- Pilih Status --</option>
                        @foreach ($maritalStatuses as $maritalStatus)
                            <option value="{{ $maritalStatus }}" @selected($currentMaritalStatus === $maritalStatus)>{{ $maritalStatus }}</option>
                        @endforeach
                        @if ($currentMaritalStatus && !in_array($currentMaritalStatus, $maritalStatuses))
                            <option value="{{ $currentMaritalStatus }}" selected>{{ $currentMaritalStatus }}</option>
                        @endif
                    </select></div>
                <div class="col-md-2 mb-3"><label class="form-label">RT</label><input class="form-control"
                        name="rt" value="{{ old('rt', $resident->rt ?? '') }}" required></div>
                <div class="col-md-2 mb-3"><label class="form-label">RW</label><input class="form-control"
                        name="rw" value="{{ old('rw', $resident->rw ?? '') }}" required></div>
            </div>
            <div class="mb-3"><label class="form-label">Alamat</label>
                <textarea class="form-control" name="address" required>{{ old('address', $resident->address ?? '') }}</textarea>
            </div>
            <div class="mb-3"><label class="form-label">Telepon</label><input class="form-control" name="phone"
                    value="{{ old('phone', $resident->phone ?? '') }}" required></div>
            <button class="btn btn-primary">Simpan</button><a class="btn btn-secondary"
                href="{{ route('penduduk.index') }}">Kembali</a>
        </form>
    </div>
</div>
@endsection
