@extends('layouts.main')

@section('content')
<div class="card">
    <h2>Dashboard Admin</h2>
    <p>Anda dapat mengelola lowongan pekerjaan dan memantau semua lamaran.</p>

    <div class="grid">
        <a class="card-link" href="{{ route('lowongan.index') }}">
            <h3>Kelola Lowongan</h3>
            <p>Tambah, edit, hapus lowongan pekerjaan.</p>
        </a>

        <a class="card-link" href="{{ route('lamaran.index') }}">
            <h3>Kelola Lamaran</h3>
            <p>Lihat dan hapus lamaran dari semua pelamar.</p>
        </a>
    </div>
</div>
@endsection
