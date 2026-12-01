<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kunjungan UKS</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #202638; }
        h1 { margin-bottom: 4px; text-align: center; font-size: 18px; }
        p { margin-top: 0; text-align: center; color: #667085; }
        table { width: 100%; margin-top: 18px; border-collapse: collapse; }
        th, td { padding: 7px; border: 1px solid #d9deea; text-align: left; }
        th { background: #edf0f8; }
    </style>
</head>
<body>
    <h1>Data Kunjungan UKS</h1>
    <p>Riwayat pelayanan kesehatan siswa</p>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Tanggal</th>
                <th>Nama Siswa</th>
                <th>Kelas</th>
                <th>Keluhan</th>
                <th>Obat</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kunjungans as $index => $kunjungan)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $kunjungan->tanggal_kunjungan }}</td>
                    <td>{{ $kunjungan->siswa?->nama ?? '-' }}</td>
                    <td>{{ $kunjungan->siswa?->kelas ?? '-' }}</td>
                    <td>{{ $kunjungan->keluhan }}</td>
                    <td>{{ $kunjungan->obat?->nama_obat ?? '-' }}</td>
                    <td>{{ $kunjungan->jumlah_obat }}</td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align: center;">Tidak ada data kunjungan.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
