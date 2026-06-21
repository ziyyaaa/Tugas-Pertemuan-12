@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<h1 class="mb-4">
    <i class="bi bi-speedometer2"></i> Dashboard Perpustakaan
</h1>

<div class="row">
    <div class="col-md-4 mb-3">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Total Buku</h5>
                <h2>{{ $totalBuku }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Buku Tersedia</h5>
                <h2>{{ $bukuTersedia }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Buku Habis</h5>
                <h2>{{ $bukuHabis }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row mt-2">
    <div class="col-md-4 mb-3">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Total Anggota</h5>
                <h2>{{ $totalAnggota }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Anggota Aktif</h5>
                <h2>{{ $anggotaAktif }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Anggota Nonaktif</h5>
                <h2>{{ $anggotaNonaktif }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6 mb-3">
        <div class="card shadow-sm">
            <div class="card-header">
                <strong>5 Buku Terbaru</strong>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    @foreach($bukuTerbaru as $buku)
                        <li class="list-group-item">
                            {{ $buku->judul }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <div class="col-md-6 mb-3">
        <div class="card shadow-sm">
            <div class="card-header">
                <strong>5 Anggota Terbaru</strong>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    @foreach($anggotaTerbaru as $anggota)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            {{ $anggota->nama }}

                            @if($anggota->status == 'Aktif')
                                <span class="badge bg-success">
                                    Aktif
                                </span>
                            @else
                                <span class="badge bg-danger">
                                    Nonaktif
                                </span>
                            @endif

                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm mt-4">
    <div class="card-header">
        <strong>Quick Links</strong>
    </div>
    <div class="card-body">
        <a href="{{ route('buku.index') }}" class="btn btn-primary me-2">
            <i class="bi bi-book"></i> Buku
        </a>

        <a href="{{ route('anggota.index') }}" class="btn btn-success me-2">
            <i class="bi bi-people"></i> Anggota
        </a>
    </div>
</div>

@endsection