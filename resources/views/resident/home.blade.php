@extends('layouts.resident') @section('title', 'Home') @section('content')
<div class="card mb-4">
    <div class="card-body">
        <h4>Selamat datang, {{ $resident->name }}</h4>
        <p>NIK: {{ $resident->nik }}</p>
    </div>
</div>
<h5>Jenis Surat Tersedia</h5>
<div class="row g-3">
    @foreach ($templates as $template)
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5>{{ $template->name }}</h5>
                    <p>{{ $template->description }}</p><a class="btn btn-primary btn-sm"
                        href="{{ route('resident.letters.create') }}#template-{{ $template->id }}">Ajukan</a>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection
