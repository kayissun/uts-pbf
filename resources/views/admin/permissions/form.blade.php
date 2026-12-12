@extends('layouts.admin') @section('title', 'Permission') @section('content')
<div class="card">
    <div class="card-body">
        <h4>{{ isset($permission) ? 'Edit' : 'Tambah' }} Permission</h4>
        <form method="POST"
            action="{{ isset($permission) ? route('permissions.update', $permission) : route('permissions.store') }}">@csrf
            @if (isset($permission))
                @method('PUT')
            @endif
            <div class="mb-3"><label class="form-label">Nama</label><input class="form-control" name="name"
                    value="{{ old('name', $permission->name ?? '') }}" required></div>
            <button class="btn btn-primary">Simpan</button><a class="btn btn-secondary"
                href="{{ route('permissions.index') }}">Kembali</a>
        </form>
    </div>
</div>
@endsection
