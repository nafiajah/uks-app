@extends('layouts.admin')

@section('title', 'Edit Kunjungan')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h2 mb-1">Edit Kunjungan</h1>
                    <p class="text-secondary mb-0">Perbarui catatan pemeriksaan siswa.</p>
                </div>
                <a href="{{ route('kunjungan.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>

            <form action="{{ route('kunjungan.update', $kunjungan) }}" method="POST" class="card border-0 shadow-sm">
                @csrf
                @method('PUT')
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label for="siswa_id" class="form-label">Siswa</label>
                        <select id="siswa_id" name="siswa_id" class="form-select @error('siswa_id') is-invalid @enderror" required>
                            <option value="">Pilih siswa</option>
                            @foreach ($siswa as $item)
                                <option value="{{ $item->id }}" @selected((string) old('siswa_id', $kunjungan->siswa_id) === (string) $item->id)>
                                    {{ $item->nama }} ({{ $item->kelas }})
                                </option>
                            @endforeach
                        </select>
                        @error('siswa_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="keluhan" class="form-label">Keluhan</label>
                        <textarea id="keluhan" name="keluhan" rows="3"
                            class="form-control @error('keluhan') is-invalid @enderror" required>{{ old('keluhan', $kunjungan->keluhan) }}</textarea>
                        @error('keluhan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="obat_id" class="form-label">Obat <span class="text-secondary">(opsional)</span></label>
                        <select id="obat_id" name="obat_id" class="form-select @error('obat_id') is-invalid @enderror">
                            <option value="">Tidak menggunakan obat</option>
                            @foreach ($obat as $item)
                                <option value="{{ $item->id }}" @selected((string) old('obat_id', $kunjungan->obat_id) === (string) $item->id)>
                                    {{ $item->nama_obat }} (stok: {{ $item->jumlah_stok }} {{ $item->satuan }})
                                </option>
                            @endforeach
                        </select>
                        @error('obat_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="jumlah_obat" class="form-label">Jumlah Obat</label>
                            <input id="jumlah_obat" name="jumlah_obat" type="number" min="0"
                                value="{{ old('jumlah_obat', $kunjungan->jumlah_obat) }}"
                                class="form-control @error('jumlah_obat') is-invalid @enderror" required>
                            @error('jumlah_obat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_kunjungan" class="form-label">Tanggal Kunjungan</label>
                            <input id="tanggal_kunjungan" name="tanggal_kunjungan" type="date"
                                value="{{ old('tanggal_kunjungan', $kunjungan->tanggal_kunjungan) }}"
                                class="form-control @error('tanggal_kunjungan') is-invalid @enderror" required>
                            @error('tanggal_kunjungan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="card-footer bg-white p-3 d-flex justify-content-end gap-2">
                    <a href="{{ route('kunjungan.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
