<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="{{ route('dashboard') }}" class="back-btn">
                    <ion-icon name="arrow-back"></ion-icon>
                </a>
                <div>
                    <h2 class="header-title">Daftar Anggota</h2>
                    <p class="header-sub">Total <span class="header-accent">{{ $data->count() }}</span> anggota
                        terdaftar</p>
                </div>
            </div>
            <div class="hidden md:block">
                <div class="date-badge">{{ now()->format('l, d F Y') }}</div>
            </div>
        </div>
    </x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600;700&display=swap');

        :root {
            --ink: #0f0e0d;
            --paper: #faf8f5;
            --cream: #f2ede5;
            --sand: #e8e0d4;
            --muted: #9b8f82;
            --accent: #c0392b;
            --teal: #0d6e6e;
            --gold: #c9a84c;
            --purple: #6d3fc0;
            --card-r: 1.5rem;
            --trans: all .3s cubic-bezier(.4, 0, .2, 1);
        }

        .detail-page,
        .detail-page * {
            font-family: 'DM Sans', sans-serif;
            box-sizing: border-box;
        }

        .detail-page {
            background: var(--paper);
            min-height: 100vh;
            padding: 3rem 0 5rem;
        }

        .header-title {
            font-family: 'DM Serif Display', serif;
            font-size: 2rem;
            color: var(--ink);
            letter-spacing: -.02em;
        }

        .header-sub {
            font-size: .8rem;
            color: var(--muted);
            margin-top: .2rem;
            font-weight: 500;
        }

        .header-accent {
            color: var(--purple);
            font-weight: 700;
        }

        .date-badge {
            font-size: .75rem;
            font-weight: 700;
            color: var(--ink);
            background: var(--cream);
            padding: .3rem .9rem;
            border-radius: 99px;
            border: 1px solid var(--sand);
        }

        .back-btn {
            width: 2.5rem;
            height: 2.5rem;
            border: 1.5px solid var(--sand);
            border-radius: .75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--muted);
            font-size: 1.1rem;
            text-decoration: none;
            transition: var(--trans);
        }

        .back-btn:hover {
            background: var(--ink);
            color: #fff;
            border-color: var(--ink);
        }

        .btn-primary {
            background: var(--purple);
            color: #fff;
            padding: .75rem 1.5rem;
            border-radius: .9rem;
            font-weight: 600;
            font-size: .85rem;
            display: flex;
            align-items: center;
            gap: .5rem;
            transition: var(--trans);
            border: none;
            cursor: pointer;
        }

        .btn-primary:hover {
            opacity: 0.9;
            transform: translateY(-1px);
        }

        .btn-icon {
            width: 2rem;
            height: 2rem;
            border-radius: .5rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: .95rem;
            cursor: pointer;
            border: none;
            transition: var(--trans);
        }

        .btn-edit {
            background: #f0ebfa;
            color: var(--purple);
            border: 1px solid #d4c4f5;
        }

        .btn-edit:hover {
            background: var(--purple);
            color: #fff;
        }

        .btn-hapus {
            background: #fdecea;
            color: var(--accent);
            border: 1px solid #f5c0bb;
        }

        .btn-hapus:hover {
            background: var(--accent);
            color: #fff;
        }

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 14, 13, .5);
            z-index: 50;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: #fff;
            width: 100%;
            max-width: 500px;
            border-radius: 1.5rem;
            padding: 2rem;
            position: relative;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-title {
            font-family: 'DM Serif Display', serif;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: var(--ink);
        }

        .form-group {
            margin-bottom: 1.2rem;
        }

        .form-group label {
            display: block;
            font-size: .75rem;
            font-weight: 700;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: .4rem;
        }

        .form-control {
            width: 100%;
            padding: .75rem 1rem;
            border: 1.5px solid var(--sand);
            border-radius: .8rem;
            outline: none;
            font-family: 'DM Sans', sans-serif;
            font-size: .88rem;
            color: var(--ink);
            background: var(--paper);
        }

        .form-control:focus {
            border-color: var(--purple);
            background: #fff;
        }

        .summary-strip {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 2rem;
        }

        .sum-card {
            flex: 1;
            min-width: 120px;
            background: #fff;
            border: 1px solid var(--sand);
            border-radius: 1.1rem;
            padding: 1.1rem 1.25rem;
        }

        .sum-label {
            font-size: .6rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .12em;
            color: var(--muted);
            margin-bottom: .3rem;
        }

        .sum-value {
            font-family: 'DM Serif Display', serif;
            font-size: 1.8rem;
            color: var(--ink);
            line-height: 1;
        }

        .sum-value.purple {
            color: var(--purple);
        }

        .toolbar {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .search-box {
            flex: 1;
            min-width: 220px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: .75rem 1rem .75rem 2.8rem;
            border: 1.5px solid var(--sand);
            border-radius: .9rem;
            background: #fff;
            font-size: .85rem;
            color: var(--ink);
            outline: none;
        }

        .search-box input:focus {
            border-color: var(--purple);
        }

        .search-box ion-icon {
            position: absolute;
            left: .9rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
            font-size: 1rem;
            pointer-events: none;
        }

        .table-wrap {
            background: #fff;
            border: 1px solid var(--sand);
            border-radius: var(--card-r);
            overflow: hidden;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table thead tr {
            background: var(--paper);
        }

        .data-table th {
            padding: .8rem 1.25rem;
            font-size: .6rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .12em;
            color: var(--muted);
            text-align: left;
            border-bottom: 1px solid var(--sand);
        }

        .data-table td {
            padding: .9rem 1.25rem;
            font-size: .83rem;
            color: var(--ink);
            border-bottom: 1px solid var(--cream);
            vertical-align: middle;
        }

        .data-table tbody tr:last-child td {
            border-bottom: none;
        }

        .data-table tbody tr:hover td {
            background: var(--paper);
        }

        .av {
            width: 2.4rem;
            height: 2.4rem;
            border-radius: .6rem;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'DM Serif Display', serif;
            font-size: .9rem;
            font-weight: 700;
        }

        .av-red {
            background: #fdecea;
            color: #c0392b;
            border: 1.5px solid #f5c0bb;
        }

        .av-teal {
            background: #e6f5f2;
            color: #0d6e6e;
            border: 1.5px solid #b8e0d9;
        }

        .av-gold {
            background: #fdf6e3;
            color: #c9a84c;
            border: 1.5px solid #f0dca0;
        }

        .av-purple {
            background: #f0ebfa;
            color: #6d3fc0;
            border: 1.5px solid #d4c4f5;
        }

        .name-cell {
            display: flex;
            align-items: center;
            gap: .8rem;
        }

        .action-cell {
            display: flex;
            align-items: center;
            gap: .4rem;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: .35rem;
            font-size: .7rem;
            font-weight: 700;
            padding: .3rem .75rem;
            border-radius: 99px;
        }

        .badge-aktif {
            background: #e6f5f2;
            color: #0d6e6e;
            border: 1px solid #b8e0d9;
        }

        .badge-nonaktif {
            background: #fdecea;
            color: #c0392b;
            border: 1px solid #f5c0bb;
        }

        .empty-state {
            text-align: center;
            padding: 4rem;
            color: var(--muted);
        }
    </style>

    @if(session('success'))
        <div style="
            padding: 1rem 1.5rem;
            background: #e6f5f2;
            color: #0d6e6e;
            border: 1px solid #b8e0d9;
            border-radius: 0.75rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.875rem;
            font-weight: 500;
        ">
            <ion-icon name="checkmark-circle" style="font-size: 1.25rem;"></ion-icon>
            {{ session('success') }}
        </div>
    @endif

    <div class="detail-page">
        <div class="max-w-7xl mx-auto px-6 lg:px-10">

            <div class="summary-strip">
                <div class="sum-card">
                    <p class="sum-label">Total Anggota</p>
                    <p class="sum-value purple">{{ $data->count() }}</p>
                </div>
            </div>

            <div class="toolbar">
                <div class="search-box">
                    <ion-icon name="search-outline"></ion-icon>
                    <input type="text" id="search-input" placeholder="Cari nama atau username...">
                </div>
                <button onclick="toggleModal('modal-tambah')" class="btn-primary">
                    <ion-icon name="add-circle-outline"></ion-icon>
                    Tambah Anggota
                </button>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Nama Anggota</th>
                            <th>Username</th>
                            <th>Terdaftar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="anggota-tbody">
                        @forelse($data as $i => $a)
                            @php
                                $avColors = ['av-red', 'av-teal', 'av-gold', 'av-purple'];
                                $av = $avColors[$i % 4];
                                $namaField = $a->nama_lengkap ?? 'N/A';
                                $namaAwal = strtoupper(substr($namaField, 0, 1));
                            @endphp
                            <tr data-search="{{ strtolower($namaField . ' ' . $a->username) }}">
                                <td style="color:var(--muted); font-size:.8rem;">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
                                </td>
                                <td>
                                    <div class="name-cell">
                                        <div class="av {{ $av }}">{{ $namaAwal }}</div>
                                        <span style="font-weight:600;">{{ $namaField }}</span>
                                    </div>
                                </td>
                                <td>{{ $a->username }}</td>
                                <td style="color:var(--muted); font-size:.8rem;">
                                    {{ $a->created_at ? $a->created_at->format('d M Y') : '-' }}
                                </td>
                                <td>
                                    @if($a->status === 'aktif')
                                        <span class="badge badge-aktif">
                                            <ion-icon name="checkmark-circle-outline"></ion-icon> Aktif
                                        </span>
                                    @else
                                        <span class="badge badge-nonaktif">
                                            <ion-icon name="close-circle-outline"></ion-icon> Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-cell">
                                        <button class="btn-icon btn-edit" title="Edit" onclick="openEdit(
                                                    {{ $a->id_user }},
                                                    '{{ addslashes($a->nama_lengkap) }}',
                                                    '{{ addslashes($a->username) }}',
                                                    '{{ addslashes($a->nis) }}',
                                                    '{{ addslashes($a->kelas) }}',
                                                    '{{ addslashes($a->alamat) }}',
                                                    '{{ $a->status }}'
                                                )">
                                            <ion-icon name="create-outline"></ion-icon>
                                        </button>

                                        <form action="{{ route('admin.anggota.destroy', $a->id_user) }}" method="POST"
                                            onsubmit="return confirm('Hapus anggota {{ addslashes($a->nama_lengkap) }}? Tindakan ini tidak bisa dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-icon btn-hapus" title="Hapus">
                                                <ion-icon name="trash-outline"></ion-icon>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="empty-state">Tidak ada data anggota.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    {{-- Modal Tambah --}}
    <div id="modal-tambah" class="modal">
        <div class="modal-content">
            <form action="{{ route('admin.anggota.store') }}" method="POST">
                @csrf
                <h3 class="modal-title">Tambah Anggota Baru</h3>

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" placeholder="Contoh: Budi Santoso"
                        required>
                </div>
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" placeholder="budisnt" required>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="form-group">
                        <label>NIS</label>
                        <input type="text" name="nis" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Kelas</label>
                        <input type="text" name="kelas" class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" rows="2" required></textarea>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="flex gap-3 mt-6">
                    <button type="button" onclick="toggleModal('modal-tambah')" class="back-btn"
                        style="flex:1; height:3rem;">
                        Batal
                    </button>
                    <button type="submit" class="btn-primary" style="flex:2; justify-content:center; height:3rem;">
                        Simpan Anggota
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Edit --}}
    <div id="modal-edit" class="modal">
        <div class="modal-content">
            <form id="form-edit" method="POST">
                @csrf
                @method('PUT')
                <h3 class="modal-title">Edit Anggota</h3>

                <div class="form-group">
                    <label>Nama Lengkap</label>
                    <input type="text" id="edit-nama" name="nama_lengkap" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" id="edit-username" name="username" class="form-control" required>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="form-group">
                        <label>NIS</label>
                        <input type="text" id="edit-nis" name="nis" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Kelas</label>
                        <input type="text" id="edit-kelas" name="kelas" class="form-control" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Alamat</label>
                    <textarea id="edit-alamat" name="alamat" class="form-control" rows="2" required></textarea>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select id="edit-status" name="status" class="form-control">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Password Baru <span
                            style="color:var(--muted); font-weight:400; text-transform:none;">(kosongkan jika tidak
                            diganti)</span></label>
                    <input type="password" name="password" class="form-control" placeholder="Min. 8 karakter">
                </div>

                <div class="flex gap-3 mt-6">
                    <button type="button" onclick="toggleModal('modal-edit')" class="back-btn"
                        style="flex:1; height:3rem;">
                        Batal
                    </button>
                    <button type="submit" class="btn-primary" style="flex:2; justify-content:center; height:3rem;">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function toggleModal(id) {
            document.getElementById(id).classList.toggle('active');
        }

        function openEdit(id, nama, username, nis, kelas, alamat, status) {
            document.getElementById('form-edit').action = '{{ url("admin/anggota") }}/' + id;
            document.getElementById('edit-nama').value = nama;
            document.getElementById('edit-username').value = username;
            document.getElementById('edit-nis').value = nis;
            document.getElementById('edit-kelas').value = kelas;
            document.getElementById('edit-alamat').value = alamat;
            document.getElementById('edit-status').value = status;
            toggleModal('modal-edit');
        }

        document.addEventListener('DOMContentLoaded', () => {
            const rows = document.querySelectorAll('#anggota-tbody tr[data-search]');
            const searchInput = document.getElementById('search-input');
            if (searchInput) {
                searchInput.addEventListener('input', e => {
                    const val = e.target.value.toLowerCase();
                    rows.forEach(r => {
                        r.style.display = r.dataset.search.includes(val) ? '' : 'none';
                    });
                });
            }
        });
    </script>

</x-app-layout>