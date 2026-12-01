@extends('layouts.admin')

@section('title', 'Dashboard Admin UKS')
@section('topbar_title', 'Dashboard')

@section('content')
<div class="admin-page-heading">
    <div>
        <h1>Dashboard UKS</h1>
        <p>Ringkasan aktivitas Unit Kesehatan Sekolah.</p>
    </div>
    <a href="{{ route('kunjungan.create') }}" class="btn admin-button">+ Catat Kunjungan</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <span class="stat-icon">S</span>
            <div><div class="stat-label">Total Siswa</div><div class="stat-value">{{ number_format($jumlahSiswa) }}</div><div class="stat-note">Terdaftar di UKS</div></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <span class="stat-icon green">O</span>
            <div><div class="stat-label">Data Obat</div><div class="stat-value">{{ number_format($jumlahObat) }}</div><div class="stat-note">Tercatat dalam persediaan</div></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <span class="stat-icon purple">K</span>
            <div><div class="stat-label">Total Kunjungan</div><div class="stat-value">{{ number_format($jumlahKunjungan) }}</div><div class="stat-note">Seluruh riwayat kunjungan</div></div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <span class="stat-icon amber">B</span>
            <div><div class="stat-label">Kunjungan Bulan Ini</div><div class="stat-value">{{ number_format($kunjunganBulanIni) }}</div><div class="stat-note">Aktivitas bulan berjalan</div></div>
        </div>
    </div>
</div>

<section class="admin-panel">
    <div class="admin-panel-title">Kunjungan Terbaru</div>
    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr><th>Tanggal</th><th>Siswa</th><th>Keluhan</th><th>Obat</th></tr>
            </thead>
            <tbody>
                @forelse ($kunjunganTerbaru as $item)
                    <tr>
                        <td>{{ $item->tanggal_kunjungan }}</td>
                        <td>{{ $item->siswa->nama ?? '-' }}</td>
                        <td>{{ $item->keluhan }}</td>
                        <td>{{ $item->obat->nama_obat ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-secondary py-4">Belum ada data kunjungan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection