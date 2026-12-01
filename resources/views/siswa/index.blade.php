@extends('layouts.admin')

@section('title', 'Data Siswa')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h2 mb-1">Data Siswa</h1>
            <p class="text-secondary mb-0">Cari dan kelola data siswa UKS.</p>
        </div>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('siswa.create') }}" class="btn btn-primary">Tambah Siswa</a>
        @endif
    </div>

    <form action="{{ route('siswa.index') }}" method="GET" class="card card-body border-0 shadow-sm mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-6">
                <label for="search" class="form-label">Cari siswa</label>
                <input id="search" name="search" type="search" class="form-control"
                placeholder="Nama, kelas, jurusan, atau no. HP" value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <label for="kelas" class="form-label">Filter kelas</label>
                <select id="kelas" name="kelas" class="form-select">
                    <option value="">Semua kelas</option>
                    @foreach ($kelasOptions as $kelas)
                        <option value="{{ $kelas }}" @selected(request('kelas') === $kelas)>{{ $kelas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary flex-grow-1">Cari</button>
                <a href="{{ route('siswa.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>

    <section class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Kelas</th>
                        <th>Jurusan</th>
                        <th>Jenis Kelamin</th>
                        <th>Nomor HP</th>
                        @if (auth()->user()->isAdmin())
                            <th class="text-end">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($siswa as $item)
                        <tr>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->kelas }}</td>
                            <td>{{ $item->jurusan }}</td>
                            <td>{{ ucfirst($item->jenis_kelamin) }}</td>
                            <td>{{ $item->nomor_hp }}</td>
                            @if (auth()->user()->isAdmin())
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('siswa.edit', $item) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form action="{{ route('siswa.destroy', $item) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Yakin ingin menghapus data siswa ini?')">Hapus</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="{{ auth()->user()->isAdmin() ? 6 : 5 }}" class="text-center text-secondary py-4">Tidak ada data siswa yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($siswa->hasPages())
            <div class="card-footer bg-white">{{ $siswa->links() }}</div>
        @endif
    </section>
@endsection
