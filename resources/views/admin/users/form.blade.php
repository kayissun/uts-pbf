@extends('layouts.admin') @section('title', 'User') @section('content')
<div class="card">
    <div class="card-body">
        <h4>{{ isset($user) ? 'Edit' : 'Tambah' }} User</h4>
        <form method="POST" action="{{ isset($user) ? route('users.update', $user) : route('users.store') }}">@csrf
            @if (isset($user))
                @method('PUT')
            @endif
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Nama</label><input class="form-control" name="name"
                        value="{{ old('name', $user->name ?? '') }}" required></div>
                <div class="col-md-6 mb-3"><label class="form-label">Email</label><input class="form-control"
                        type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required></div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Password
                        {{ isset($user) ? '(kosongkan jika tidak diubah)' : '' }}</label><input class="form-control"
                        type="password" name="password" @unless (isset($user))required @endunless></div>
                <div class="col-md-6 mb-3"><label class="form-label">Role</label><select class="form-select"
                        name="roles[]" multiple>
                        @foreach ($roles as $role)
                            <option value="{{ $role->id }}" @selected(isset($user) && $user->roles->contains($role->id))>{{ $role->name }}
                            </option>
                        @endforeach
                    </select></div>
            </div>
            <button class="btn btn-primary">Simpan</button><a class="btn btn-secondary"
                href="{{ route('users.index') }}">Kembali</a>
        </form>
    </div>
</div>
@endsection
