@extends('layouts.main')

@section('content')
<div class="card shadow">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Daftar Lowongan Pekerjaan</h4>
        @if(auth()->user()->role == 'admin')
        <a href="{{ route('lowongan.create') }}" class="btn btn-primary">Tambah Lowongan</a>
        @endif
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Posisi</th>
                    <th>Perusahaan</th>
                    <th>Lokasi</th>
                    <th>Gaji</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($lowongans as $l)
                <tr>
                    <td>{{ $l->posisi }}</td>
                    <td>{{ $l->perusahaan }}</td>
                    <td>{{ $l->lokasi_kerja }}</td>
                    <td>Rp {{ number_format($l->gaji) }}</td>
                    <td>
                        @if(auth()->user()->role == 'admin')
                        <a href="{{ route('lowongan.edit', $l->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('lowongan.destroy', $l->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</button>
                        </form>
                        @else
                        <a href="{{ route('lamaran.create', ['lowongan_id' => $l->id]) }}" class="btn btn-success btn-sm">Lamar Sekarang</a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection