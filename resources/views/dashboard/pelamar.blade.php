@extends('layouts.main')

@section('content')
<div class="card">
    <h2>Dashboard Pelamar</h2>
    <p>Anda dapat membuat lamaran dan mengelola lamaran milik Anda sendiri.</p>

    <div class="grid">
        <a class="card-link" href="{{ route('lamaran.create') }}">
            <h3>Buat Lamaran</h3>
            <p>Isi deskripsi singkat dan upload CV.</p>
        </a>

        <a class="card-link" href="{{ route('lamaran.index') }}">
            <h3>Lamaran Saya</h3>
            <p>Lihat dan edit lamaran milik Anda.</p>
        </a>
    </div>
</div>
@endsection
