@extends('layouts.main')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card shadow border-0">
            <div class="card-body p-5 text-center bg-white rounded">
                @if(auth()->user()->role == 'admin')
                    <h2 class="fw-bold">Selamat Datang, Admin JobFinder!</h2>
                    <p class="text-muted">Anda memiliki akses penuh untuk mengelola lowongan dan melihat lamaran masuk.</p>
                    <hr>
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <a href="/lowongan" class="btn btn-primary btn-lg w-100 py-3">Kelola Lowongan</a>
                        </div>
                        <div class="col-md-6">
                            <a href="/lamaran" class="btn btn-dark btn-lg w-100 py-3">Lihat Semua Lamaran</a>
                        </div>
                    </div>
                @else
                    <h2 class="fw-bold">Halo, {{ auth()->user()->name }}!</h2>
                    <p class="text-muted">Temukan pekerjaan impianmu di wilayah Kabupaten Bandung sekarang juga.</p>
                    <hr>
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <a href="/lowongan" class="btn btn-success btn-lg w-100 py-3">Cari Lowongan</a>
                        </div>
                        <div class="col-md-6">
                            <a href="/lamaran" class="btn btn-outline-success btn-lg w-100 py-3">Status Lamaran Saya</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection