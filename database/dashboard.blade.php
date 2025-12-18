@extends('layouts.main')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card shadow border-0 overflow-hidden">
            <div class="card-body p-5 text-center bg-white">
                @if(auth()->user()->role == 'admin')
                    <h2 class="fw-bold text-primary">Selamat Datang, Admin JobFinder!</h2>
                    <p class="text-muted">Dinas Tenaga Kerja Kabupaten Bandung - Kendali Penuh Sistem</p>
                    <hr>
                    <div class="row mt-4">
                        <div class="col-md-6 mb-3">
                            <div class="card bg-primary text-white p-3">
                                <h5>Manajemen Lowongan</h5>
                                <a href="/lowongan" class="btn btn-light mt-2">Buka Menu</a>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="card bg-dark text-white p-3">
                                <h5>Daftar Lamaran Masuk</h5>
                                <a href="/lamaran" class="btn btn-light mt-2">Lihat Semua</a>
                            </div>
                        </div>
                    </div>
                @else
                    <h2 class="fw-bold text-success">Halo, {{ auth()->user()->name }}!</h2>
                    <p class="text-muted">Siap bekerja di Kabupaten Bandung? Cari lowongan impianmu sekarang.</p>
                    <hr>
                    <div class="row mt-4">
                        <div class="col-md-6 mb-3">
                            <a href="/lowongan" class="btn btn-success btn-lg w-100 py-4">Cari Lowongan Kerja</a>
                        </div>
                        <div class="col-md-6 mb-3">
                            <a href="/lamaran" class="btn btn-outline-success btn-lg w-100 py-4">Status Lamaran Saya</a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection