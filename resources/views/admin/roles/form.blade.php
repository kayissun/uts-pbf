@extends('layouts.admin') @section('title', 'Role') @section('content')
<div class="card">
    <div class="card-body">
        <h4>{{ isset($role) ? 'Edit' : 'Tambah' }} Role</h4>
        <form method="POST" action="{{ isset($role) ? route('roles.update', $role) : route('roles.store') }}">@csrf
            @if (isset($role))
                @method('PUT')
            @endif
            <div class="mb-3"><label class="form-label">Nama</label><input class="form-control" name="name"
                    value="{{ old('name', $role->name ?? '') }}" required></div>
            <div class="mb-3"><label class="form-label">Permissions</label>
                @foreach ($permissions as $permission)
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="permissions[]"
                            value="{{ $permission->id }}" id="p{{ $permission->id }}"
                            @checked(isset($role) && $role->permissions->contains($permission->id))><label class="form-check-label"
                            for="p{{ $permission->id }}">{{ $permission->name }}</label></div>
                @endforeach
            </div>
            <button class="btn btn-primary">Simpan</button><a class="btn btn-secondary"
                href="{{ route('roles.index') }}">Kembali</a>
        </form>
    </div>
</div>
@endsection
