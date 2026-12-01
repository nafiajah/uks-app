@extends('layouts.admin')

@section('title', 'Edit Obat')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h2 mb-1">Edit Obat</h1>
                    <p class="text-secondary mb-0">Perbarui data {{ $obat->nama_obat }}.</p>
                </div>
                <a href="{{ route('obat.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>

            <form action="{{ route('obat.update', $obat) }}" method="POST" class="card border-0 shadow-sm">
                @csrf
                @method('PUT')
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label for="nama_obat" class="form-label">Nama Obat</label>
                        <input id="nama_obat" name="nama_obat" type="text" value="{{ old('nama_obat', $obat->nama_obat) }}"
                            class="form-control @error('nama_obat') is-invalid @enderror" required>
                        @error('nama_obat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="kategori" class="form-label">Kategori</label>
                        <input id="kategori" name="kategori" type="text" value="{{ old('kategori', $obat->kategori) }}"
                            class="form-control @error('kategori') is-invalid @enderror" required>
                        @error('kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="jumlah_stok" class="form-label">Jumlah Stok</label>
                            <input id="jumlah_stok" name="jumlah_stok" type="number" min="0" value="{{ old('jumlah_stok', $obat->jumlah_stok) }}"
                                class="form-control @error('jumlah_stok') is-invalid @enderror" required>
                            @error('jumlah_stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="satuan" class="form-label">Satuan</label>
                            <input id="satuan" name="satuan" type="text" value="{{ old('satuan', $obat->satuan) }}"
                                class="form-control @error('satuan') is-invalid @enderror" required>
                            @error('satuan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="tanggal_kadaluarsa" class="form-label">Tanggal Kedaluwarsa <span class="text-secondary">(opsional)</span></label>
                        <input id="tanggal_kadaluarsa" name="tanggal_kadaluarsa" type="date"
                            value="{{ old('tanggal_kadaluarsa', $obat->tanggal_kadaluarsa) }}"
                            class="form-control @error('tanggal_kadaluarsa') is-invalid @enderror">
                        @error('tanggal_kadaluarsa')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="card-footer bg-white p-3 d-flex justify-content-end gap-2">
                    <a href="{{ route('obat.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
