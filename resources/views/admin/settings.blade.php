@extends('layouts.admin') @section('title', 'Pengaturan') @section('content')
<div class="card">
    <div class="card-body">
        <h4>Pengaturan Desa</h4>
        <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data">@csrf @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3"><label>Nama Desa</label><input class="form-control" name="village_name"
                        value="{{ old('village_name', $setting->village_name ?? '') }}" required></div>
                <div class="col-md-6 mb-3"><label>Email Desa</label><input class="form-control" type="email"
                        name="village_email" value="{{ old('village_email', $setting->village_email ?? '') }}" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3"><label>Alamat Desa</label>
                    <textarea class="form-control" name="village_address" required>{{ old('village_address', $setting->village_address ?? '') }}</textarea>
                </div>
                <div class="col-md-6 mb-3"><label>Telepon Desa</label><input class="form-control" name="village_phone"
                        value="{{ old('village_phone', $setting->village_phone ?? '') }}" required></div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3"><label>Website</label><input class="form-control" name="village_website"
                        value="{{ old('village_website', $setting->village_website ?? '') }}"></div>
                <div class="col-md-4 mb-3"><label>Kecamatan</label><input class="form-control" name="subdistrict_name"
                        value="{{ old('subdistrict_name', $setting->subdistrict_name ?? '') }}" required></div>
                <div class="col-md-4 mb-3"><label>Kabupaten</label><input class="form-control" name="regency_name"
                        value="{{ old('regency_name', $setting->regency_name ?? '') }}" required></div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3"><label>Provinsi</label><input class="form-control" name="province_name"
                        value="{{ old('province_name', $setting->province_name ?? '') }}" required></div>
                <div class="col-md-4 mb-3"><label>Nama Pejabat</label><input class="form-control" name="official_name"
                        value="{{ old('official_name', $setting->official_name ?? '') }}" required></div>
                <div class="col-md-4 mb-3"><label>Jabatan</label><input class="form-control" name="official_position"
                        value="{{ old('official_position', $setting->official_position ?? '') }}" required></div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3"><label>Telepon Pejabat</label><input class="form-control"
                        name="official_phone" value="{{ old('official_phone', $setting->official_phone ?? '') }}"
                        required></div>
                <div class="col-md-4 mb-3"><label>Email Pejabat</label><input class="form-control" type="email"
                        name="official_email" value="{{ old('official_email', $setting->official_email ?? '') }}"
                        required></div>
                <div class="col-md-4 mb-3"><label>NIPD</label><input class="form-control" name="official_nipd"
                        value="{{ old('official_nipd', $setting->official_nipd ?? '') }}" required></div>
            </div>
            <div class="mb-3"><label class="form-label">Logo Desa</label>
                @if (!empty($setting?->village_logo))
                    <div class="mb-2"><img src="{{ asset('storage/' . $setting->village_logo) }}" alt="Logo desa"
                            style="max-width:120px;max-height:120px;"></div>
                @endif
                <input class="form-control" type="file" name="village_logo"
                    accept="image/png,image/jpeg,image/gif,image/svg+xml"><small class="text-muted">PNG, JPG, GIF, atau
                    SVG. Maksimal 2 MB. Kosongkan jika tidak ingin mengganti.</small>
            </div>
            <button class="btn btn-primary">Simpan Pengaturan</button>
        </form>
    </div>
</div>
@endsection
