@extends('layouts.admin')

@section('title', 'Edit Siswa')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h2 mb-1">Edit Siswa</h1>
                    <p class="text-secondary mb-0">Perbarui informasi {{ $siswa->nama }}.</p>
                </div>
                <a href="{{ route('siswa.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </div>

            <form action="{{ route('siswa.update', $siswa) }}" method="POST" class="card border-0 shadow-sm">
                @csrf
                @method('PUT')
                <div class="card-body p-4">
                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama</label>
                        <input id="nama" name="nama" type="text" value="{{ old('nama', $siswa->nama) }}"
                            class="form-control @error('nama') is-invalid @enderror" required>
                        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="kelas" class="form-label">Kelas</label>
                        <input id="kelas" name="kelas" type="text" value="{{ old('kelas', $siswa->kelas) }}"
                            class="form-control @error('kelas') is-invalid @enderror" required>
                        @error('kelas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="jurusan" class="form-label">Jurusan</label>
                        <input id="jurusan" name="jurusan" type="text" value="{{ old('jurusan', $siswa->jurusan) }}"
                            class="form-control @error('jurusan') is-invalid @enderror" required>
                        @error('jurusan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                        <select id="jenis_kelamin" name="jenis_kelamin"
                            class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                            <option value="">Pilih jenis kelamin</option>
                            <option value="laki-laki" @selected(old('jenis_kelamin', $siswa->jenis_kelamin) === 'laki-laki')>Laki-laki</option>
                            <option value="perempuan" @selected(old('jenis_kelamin', $siswa->jenis_kelamin) === 'perempuan')>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="nomor_hp" class="form-label">No. HP</label>
                        <input id="nomor_hp" name="nomor_hp" type="tel" inputmode="numeric" pattern="[0-9]*"
                            maxlength="255" value="{{ old('nomor_hp', $siswa->nomor_hp) }}"
                            oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                            class="form-control @error('nomor_hp') is-invalid @enderror" required>
                        @error('nomor_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="card-footer bg-white p-3 d-flex justify-content-end gap-2">
                    <a href="{{ route('siswa.index') }}" class="btn btn-outline-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection