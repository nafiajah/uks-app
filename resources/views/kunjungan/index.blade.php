@extends('layouts.admin')

@section('title', 'Data Kunjungan')
@section('topbar_title', 'Data Kunjungan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h2 mb-1">Data Kunjungan UKS</h1>
            <p class="text-secondary mb-0">Riwayat pelayanan kesehatan siswa.</p>
        </div>
        @if (auth()->user()->isAdmin())
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('kunjungan.create') }}" class="btn admin-button">+ Tambah Kunjungan</a>
                <a href="{{ route('kunjungan.export.pdf', request()->query()) }}" class="btn btn-outline-secondary">Export PDF</a>
                <a href="{{ route('kunjungan.export.excel', request()->query()) }}" class="btn btn-outline-success">Export Excel</a>
            </div>
        @endif
    </div>

    <form action="{{ route('kunjungan.index') }}" method="GET" class="card card-body border-0 shadow-sm mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-lg-5">
                <label for="search" class="form-label">Cari kunjungan</label>
                <input id="search" name="search" type="search" class="form-control"
                    placeholder="Nama/kelas siswa, obat, atau keluhan" value="{{ request('search') }}">
            </div>
            <div class="col-sm-5 col-lg-2">
                <label for="date_from" class="form-label">Dari tanggal</label>
                <input id="date_from" name="date_from" type="date" class="form-control" value="{{ request('date_from') }}">
            </div>
            <div class="col-sm-5 col-lg-2">
                <label for="date_to" class="form-label">Sampai tanggal</label>
                <input id="date_to" name="date_to" type="date" class="form-control" value="{{ request('date_to') }}">
            </div>
            <div class="col-sm-7 col-lg-3 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary flex-grow-1">Filter</button>
                <a href="{{ route('kunjungan.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>

    <section class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Siswa</th>
                        <th>Keluhan</th>
                        <th>Obat</th>
                        <th>Jumlah</th>
                        @if (auth()->user()->isAdmin())
                            <th class="text-end">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kunjungan as $item)
                        <tr>
                            <td class="text-nowrap">{{ $item->tanggal_kunjungan }}</td>
                            <td>{{ $item->siswa->nama }}</td>
                            <td>{{ $item->keluhan }}</td>
                            <td>{{ $item->obat->nama_obat ?? '-' }}</td>
                            <td>{{ $item->jumlah_obat }}</td>
                            @if (auth()->user()->isAdmin())
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('kunjungan.edit', $item) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form action="{{ route('kunjungan.destroy', $item) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Yakin ingin menghapus data kunjungan ini?')">Hapus</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="{{ auth()->user()->isAdmin() ? 6 : 5 }}" class="text-center text-secondary py-4">Tidak ada kunjungan yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($kunjungan->hasPages())
            <div class="card-footer bg-white">{{ $kunjungan->links() }}</div>
        @endif
    </section>
@endsection
