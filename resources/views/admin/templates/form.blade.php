@extends('layouts.admin') @section('title', 'Master Surat') @section('content')
<div class="card">
    <div class="card-body">
        <h4>{{ isset($template) ? 'Edit' : 'Tambah' }} Template Surat</h4>
        <form method="POST"
            action="{{ isset($template) ? route('template-surat.update', $template) : route('template-surat.store') }}">@csrf
            @if (isset($template))
                @method('PUT')
            @endif
            <div class="mb-3"><label class="form-label">Nama Surat</label><input class="form-control" name="name"
                    value="{{ old('name', $template->name ?? '') }}" required></div>
            <div class="mb-3"><label class="form-label">Deskripsi</label>
                <textarea class="form-control" name="description">{{ old('description', $template->description ?? '') }}</textarea>
            </div>
            <div class="mb-3"><label class="form-label">Status</label><select class="form-select" name="status">
                    <option value="draft" @selected(old('status', $template->status ?? '') == 'draft')>Draft</option>
                    <option value="active" @selected(old('status', $template->status ?? '') == 'active')>Aktif</option>
                    <option value="archived" @selected(old('status', $template->status ?? '') == 'archived')>Diarsipkan</option>
                </select></div>
            <div class="mb-3"><label class="form-label">Konten Template</label>
                <textarea class="form-control" rows="10" name="content_template" required>{{ old('content_template', $template->content_template ?? '') }}</textarea>
            </div>
            <button class="btn btn-primary">Simpan</button><a class="btn btn-secondary"
                href="{{ route('template-surat.index') }}">Kembali</a>
        </form>
    </div>
</div>
@endsection
