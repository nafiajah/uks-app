@extends('layouts.app')

@section('title', 'Dashboard UKS')

@section('content')
    <div class="mb-4">
        <h1 class="h2 mb-1">Dashboard UKS</h1>
        <p class="text-secondary mb-0">Ringkasan data kesehatan sekolah.</p>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-secondary mb-2">Total Siswa</p>
                    <p class="display-6 fw-semibold mb-0">{{ number_format($jumlahSiswa) }}</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-secondary mb-2">Data Obat</p>
                    <p class="display-6 fw-semibold mb-0">{{ number_format($jumlahObat) }}</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-secondary mb-2">Total Kunjungan</p>
                    <p class="display-6 fw-semibold mb-0">{{ number_format($jumlahKunjungan) }}</p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-secondary mb-2">Kunjungan Bulan Ini</p>
                    <p class="display-6 fw-semibold mb-0">{{ number_format($kunjunganBulanIni) }}</p>
                </div>
            </div>
        </div>
    </div>

    <section class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h2 class="h5 mb-0">Kunjungan Terbaru</h2>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Siswa</th>
                        <th>Keluhan</th>
                        <th>Obat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kunjunganTerbaru as $item)
                        <tr>
                            <td>{{ $item->tanggal_kunjungan }}</td>
                            <td>{{ $item->siswa->nama }}</td>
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
