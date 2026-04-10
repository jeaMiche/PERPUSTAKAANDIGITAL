<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h2 { font-size: 16px; margin-bottom: 4px; }
        p { font-size: 11px; color: #888; margin: 0 0 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        th { background: #f0f0f0; font-size: 11px; }
    </style>
</head>
<body>
    <h2>Riwayat Peminjaman</h2>
    <p>Dicetak pada: {{ now()->format('d M Y, H:i') }}</p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Siswa</th>  {{-- ← tambah kolom ini --}}
                <th>Judul Buku</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peminjaman as $i => $p)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $p->anggota->user->nama_lengkap ?? $p->anggota->user->username ?? '-' }}</td>
                <td>{{ $p->buku->judul_buku ?? '-' }}</td>
                <td>{{ $p->tgl_pinjam ? \Carbon\Carbon::parse($p->tgl_pinjam)->format('d M Y') : '-' }}</td>
                <td>{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('d M Y') : '-' }}</td>
                <td>{{ ucfirst($p->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>