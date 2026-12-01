@extends('layouts.admin')

@section('title', 'Data Obat')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h2 mb-1">Data Obat</h1>
            <p class="text-secondary mb-0">Pantau persediaan obat UKS.</p>
        </div>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('obat.create') }}" class="btn btn-primary">Tambah Obat</a>
        @endif
    </div>

    <form action="{{ route('obat.index') }}" method="GET" class="card card-body border-0 shadow-sm mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-6">
                <label for="search" class="form-label">Cari obat</label>
                <input id="search" name="search" type="search" class="form-control"
                    placeholder="Nama, kategori, atau satuan" value="{{ request('search') }}">
            </div>
            <div class="col-md-4">
                <label for="kategori" class="form-label">Filter kategori</label>
                <select id="kategori" name="kategori" class="form-select">
                    <option value="">Semua kategori</option>
                    @foreach ($kategoriOptions as $kategori)
                        <option value="{{ $kategori }}" @selected(request('kategori') === $kategori)>{{ $kategori }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-outline-primary flex-grow-1">Cari</button>
                <a href="{{ route('obat.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>

    <section class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nama Obat</th>
                        <th>Kategori</th>
                        <th>Jumlah Stok</th>
                        <th>Satuan</th>
                        <th>Kedaluwarsa</th>
                        @if (auth()->user()->isAdmin())
                            <th class="text-end">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($obats as $obat)
                        <tr>
                            <td>{{ $obat->nama_obat }}</td>
                            <td>{{ $obat->kategori }}</td>
                            <td>{{ $obat->jumlah_stok }}</td>
                            <td>{{ $obat->satuan }}</td>
                            <td>{{ $obat->tanggal_kadaluarsa ?? '-' }}</td>
                            @if (auth()->user()->isAdmin())
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('obat.edit', $obat) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form action="{{ route('obat.destroy', $obat) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('Yakin ingin menghapus data obat ini?')">Hapus</button>
                                    </form>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="{{ auth()->user()->isAdmin() ? 6 : 5 }}" class="text-center text-secondary py-4">Tidak ada data obat yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($obats->hasPages())
            <div class="card-footer bg-white">{{ $obats->links() }}</div>
        @endif
    </section>
@endsection
