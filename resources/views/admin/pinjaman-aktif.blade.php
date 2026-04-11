<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-4">
                <a href="{{ route('dashboard') }}" class="back-btn">
                    <ion-icon name="arrow-back"></ion-icon>
                </a>
                <div>
                    <h2 class="header-title">Peminjaman Aktif</h2>
                    <p class="header-sub">Total <span class="header-accent">{{ $data->count() }}</span> transaksi aktif
                    </p>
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
            font-family: 'DM Sans', sans-serif;
        }

        .btn-primary:hover {
            opacity: .9;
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

        .sum-value.red {
            color: var(--accent);
        }

        .sum-value.purple {
            color: var(--purple);
        }

        .sum-value.teal {
            color: var(--teal);
        }

        .sum-value.green {
            color: #16a34a;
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
            font-family: 'DM Sans', sans-serif;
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

        .filter-tabs {
            display: flex;
            gap: .5rem;
        }

        .filter-tab {
            font-size: .68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .1em;
            padding: .4rem .9rem;
            border-radius: 99px;
            border: 1.5px solid var(--sand);
            background: #fff;
            color: var(--muted);
            cursor: pointer;
            transition: var(--trans);
        }

        .filter-tab.active {
            background: var(--ink);
            color: #fff;
            border-color: var(--ink);
        }

        .filter-tab.active-late {
            background: var(--accent);
            color: #fff;
            border-color: var(--accent);
        }

        .filter-tab.active-ok {
            background: var(--teal);
            color: #fff;
            border-color: var(--teal);
        }

        .count-chip {
            font-size: .72rem;
            font-weight: 700;
            color: var(--muted);
            background: var(--cream);
            border: 1px solid var(--sand);
            padding: .4rem .9rem;
            border-radius: 99px;
            white-space: nowrap;
        }

        .count-chip span {
            color: var(--purple);
        }

        .section-rule {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 2rem 0;
        }

        .section-rule span {
            font-family: 'DM Serif Display', serif;
            font-size: .8rem;
            color: var(--muted);
            white-space: nowrap;
            font-style: italic;
        }

        .section-rule::before,
        .section-rule::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--sand);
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

        .chip {
            font-size: .6rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .1em;
            padding: .25rem .75rem;
            border-radius: 99px;
            white-space: nowrap;
        }

        .chip-ok {
            background: #e6f5f2;
            color: #0d6e6e;
            border: 1px solid #b8e0d9;
        }

        .chip-bad {
            background: #fdecea;
            color: #c0392b;
            border: 1px solid #f5c0bb;
        }

        .chip-returned {
            background: #f0fdf4;
            color: #16a34a;
            border: 1px solid #bbf7d0;
        }

        .days-late {
            font-size: .7rem;
            color: var(--accent);
            font-weight: 700;
            margin-top: .2rem;
        }

        .action-cell {
            display: flex;
            align-items: center;
            gap: .4rem;
        }

        .empty-row td {
            text-align: center;
            padding: 4rem;
            color: var(--muted);
            font-size: .85rem;
        }

        /* Modal */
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
            box-sizing: border-box;
        }

        .form-control:focus {
            border-color: var(--purple);
            background: #fff;
        }

        @media(max-width:768px) {

            .data-table th:nth-child(4),
            .data-table td:nth-child(4) {
                display: none;
            }

            .filter-tabs {
                display: none;
            }

            .summary-strip {
                grid-template-columns: 1fr 1fr;
                display: grid;
            }
        }
    </style>


    <div class="detail-page">
        <div class="max-w-7xl mx-auto px-6 lg:px-10">

            @php
                $today = \Carbon\Carbon::today();
                $totalAktif = $data->count();
                $terlambat = $data->filter(fn($p) => $p->tgl_kembali && \Carbon\Carbon::parse($p->tgl_kembali)->startOfDay()->lt($today))->count();
                $tepatWaktu = $totalAktif - $terlambat;
                $totalKembali = $riwayat->count();
            @endphp

            @if(Auth::user()->role == 'admin')
                <a href="{{ route('peminjaman.exportPdf') }}" style="
                                                display: inline-flex;
                                                align-items: center;
                                                gap: .4rem;
                                                background: var(--accent);
                                                color: white;
                                                padding: .55rem 1rem;
                                                border-radius: .75rem;
                                                font-size: .75rem;
                                                font-weight: 600;
                                                text-decoration: none;
                                                white-space: nowrap;
                                            ">
                    <ion-icon name="document-outline"></ion-icon>
                    Export PDF
                </a>
            @endif

            <div class="summary-strip">
                <div class="sum-card">
                    <p class="sum-label">Total Aktif</p>
                    <p class="sum-value purple">{{ $totalAktif }}</p>
                </div>
                <div class="sum-card">
                    <p class="sum-label">Belum Terlambat</p>
                    <p class="sum-value teal">{{ $tepatWaktu }}</p>
                </div>
                <div class="sum-card">
                    <p class="sum-label">Terlambat</p>
                    <p class="sum-value red">{{ $terlambat }}</p>
                </div>
                <div class="sum-card">
                    <p class="sum-label">Sudah Dikembalikan</p>
                    <p class="sum-value green">{{ $totalKembali }}</p>
                </div>
            </div>

            <div class="section-rule"><span>peminjaman aktif</span></div>

            <div class="toolbar">
                <div class="search-box">
                    <ion-icon name="search-outline"></ion-icon>
                    <input type="text" id="search-input" placeholder="Cari nama user atau judul buku…">
                </div>
                <div class="filter-tabs">
                    <button class="filter-tab active" data-filter="all">Semua</button>
                    <button class="filter-tab" data-filter="ok">Tepat Waktu</button>
                    <button class="filter-tab" data-filter="late">Terlambat</button>
                </div>
                <div class="count-chip">Menampilkan <span id="visible-count">{{ $data->count() }}</span> dari
                    {{ $data->count() }}
                </div>
                <button onclick="toggleModal('modal-tambah')" class="btn-primary">
                    <ion-icon name="add-circle-outline"></ion-icon>
                    Tambah Peminjaman
                </button>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>user</th>
                            <th>Judul Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="pinjaman-tbody">
                        @forelse($data as $i => $p)
                            @php
                                $avColors = ['av-red', 'av-teal', 'av-gold', 'av-purple'];
                                $av = $avColors[$i % 4];
                                $namaAwal = strtoupper(substr($p->user->nama_lengkap ?? $p->user->username ?? '?', 0, 1));
                                $isLate = $p->tgl_kembali && \Carbon\Carbon::parse($p->tgl_kembali)->startOfDay()->lt($today);
                                $daysLate = $isLate ? (int) \Carbon\Carbon::parse($p->tgl_kembali)->startOfDay()->diffInDays($today) : 0;
                                $statusKey = $isLate ? 'late' : 'ok';
                            @endphp
                            <tr data-search="{{ strtolower(($p->user->nama_lengkap ?? $p->user->username ?? '') . ' ' . ($p->buku->judul_buku ?? '')) }}"
                                data-status="{{ $statusKey }}">
                                <td>{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:.8rem;">
                                        <div class="av {{ $av }}">{{ $namaAwal }}</div>
                                        <div>
                                            <div style="font-weight:600;">
                                                {{ $p->user->nama_lengkap ?? $p->user->username ?? '-' }}
                                            </div>
                                            <div style="font-size:.7rem;color:var(--muted);">@
                                                {{ $p->user->username ?? '-' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td style="font-weight:600;">{{ $p->buku->judul_buku ?? '-' }}</td>
                                <td style="font-size:.78rem;">
                                    {{ $p->tgl_pinjam ? \Carbon\Carbon::parse($p->tgl_pinjam)->format('d M Y') : '-' }}
                                </td>
                                <td style="font-size:.78rem;">
                                    {{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('d M Y') : '-' }}
                                    @if($isLate)
                                    <div class="days-late">{{ $daysLate }} hari terlambat</div>@endif
                                </td>
                                <td>
                                    @if($isLate)
                                        <span class="chip chip-bad">Terlambat</span>
                                    @else
                                        <span class="chip chip-ok">Belum Terlambat</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-cell">
                                        <button class="btn-icon btn-edit" title="Edit" onclick="openEditPinjaman({{ $p->id_peminjaman }}, {{ $p->id_user ?? '' }}, 
                                                                            {{ $p->id_buku }},
                                                                            '{{ $p->tgl_pinjam ? \Carbon\Carbon::parse($p->tgl_pinjam)->format('Y-m-d') : '' }}',
                                                                            '{{ $p->tgl_kembali ? \Carbon\Carbon::parse($p->tgl_kembali)->format('Y-m-d') : '' }}',
                                                                            '{{ $p->status }}'
                                                                        )">
                                            <ion-icon name="create-outline"></ion-icon>
                                        </button>
                                        <form action="{{ route('peminjaman.destroy', $p->id_peminjaman) }}" method="POST"
                                            onsubmit="return confirm('Hapus data peminjaman ini?')">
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
                            <tr class="empty-row">
                                <td colspan="7">Tidak ada peminjaman aktif saat ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="section-rule"><span>riwayat pengembalian</span></div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Anggota</th>
                            <th>Judul Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Dikembalikan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayat as $i => $p)
                            @php
                                $avColors = ['av-red', 'av-teal', 'av-gold', 'av-purple'];
                                $av = $avColors[$i % 4];
                                $namaAwal = strtoupper(substr($p->user->nama_lengkap ?? $p->user->username ?? '?', 0, 1));                            
                            @endphp
                            <tr>
                                <td>{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:.8rem;">
                                        <div class="av {{ $av }}">{{ $namaAwal }}</div>
                                        <div>
                                            <div style="font-weight:600;">
                                                {{ $p->user->nama_lengkap ?? $p->user->username ?? '-' }}
                                            </div>
                                            <div style="font-size:.7rem;color:var(--muted);">@
                                                {{ $p->user->username ?? '-' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td style="font-weight:600;">{{ $p->buku->judul_buku ?? '-' }}</td>
                                <td style="font-size:.78rem;">
                                    {{ $p->tgl_pinjam ? \Carbon\Carbon::parse($p->tgl_pinjam)->format('d M Y') : '-' }}
                                </td>
                                <td style="font-size:.78rem;">
                                    {{ $p->updated_at ? \Carbon\Carbon::parse($p->updated_at)->format('d M Y') : '-' }}
                                </td>
                                <td><span class="chip chip-returned">Dikembalikan</span></td>
                            </tr>
                        @empty
                            <tr class="empty-row">
                                <td colspan="6">Belum ada buku yang dikembalikan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

    <div id="modal-tambah" class="modal">
        <div class="modal-content">
            <form action="{{ route('peminjaman.store') }}" method="POST">
                @csrf
                <h3 class="modal-title">Tambah Peminjaman</h3>

                <div class="form-group">
                    <label>user</label>
                    <select name="id_user" class="form-control" required>
                        <option value="" disabled selected>Pilih Anggota...</option>
                        @foreach($userList as $s)
                            <option value="{{ $s->id_user }}">{{ $s->nama_lengkap }} ({{ $s->username }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Buku</label>
                    <select name="id_buku" class="form-control" required>
                        <option value="" disabled selected>Pilih buku...</option>
                        @foreach($bukuList as $b)
                            <option value="{{ $b->id_buku }}">{{ $b->judul_buku }} (stok: {{ $b->stok }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Pinjam</label>
                    <input type="date" name="tgl_pinjam" class="form-control" value="{{ now()->format('Y-m-d') }}"
                        required>
                </div>

                <div class="form-group">
                    <label>Tanggal Kembali</label>
                    <input type="date" name="tgl_kembali" class="form-control" required>
                </div>

                <div class="flex gap-3 mt-6">
                    <button type="button" onclick="toggleModal('modal-tambah')" class="back-btn"
                        style="flex:1;height:3rem;">Batal</button>
                    <button type="submit" class="btn-primary" style="flex:2;justify-content:center;height:3rem;">
                        Simpan Peminjaman
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="modal-edit-pinjaman" class="modal">
        <div class="modal-content">
            <form id="form-edit-pinjaman" method="POST">
                @csrf
                @method('PATCH')
                <h3 class="modal-title">Edit Peminjaman</h3>

                <div class="form-group">
                    <label>user</label>
                    <select id="ep-user" name="id_user" class="form-control" required>
                        @foreach($userList as $s)
                            <option value="{{ $s->id_user }}">{{ $s->nama_lengkap }} ({{ $s->username }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Buku</label>
                    <select id="ep-buku" name="id_buku" class="form-control" required>
                        @foreach($bukuList as $b)
                            <option value="{{ $b->id_buku }}">{{ $b->judul_buku }} (stok: {{ $b->stok }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal Pinjam</label>
                    <input type="date" id="ep-tgl-pinjam" name="tgl_pinjam" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Tanggal Kembali</label>
                    <input type="date" id="ep-tgl-kembali" name="tgl_kembali" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select id="ep-status" name="status" class="form-control">
                        <option value="dipinjam">Dipinjam</option>
                        <option value="dikembalikan">Dikembalikan</option>
                    </select>
                </div>

                <div class="flex gap-3 mt-6">
                    <button type="button" onclick="toggleModal('modal-edit-pinjaman')" class="back-btn"
                        style="flex:1;height:3rem;">Batal</button>
                    <button type="submit" class="btn-primary" style="flex:2;justify-content:center;height:3rem;">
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

        function openEditPinjaman(id, idUser, idBuku, tglPinjam, tglKembali, status) {
            document.getElementById('form-edit-pinjaman').action = '{{ url("peminjaman") }}/' + id;
            document.getElementById('ep-user').value = idUser;
            document.getElementById('ep-buku').value = idBuku;
            document.getElementById('ep-tgl-pinjam').value = tglPinjam;
            document.getElementById('ep-tgl-kembali').value = tglKembali;
            document.getElementById('ep-status').value = status;
            toggleModal('modal-edit-pinjaman');
        }

        document.addEventListener('DOMContentLoaded', () => {
            const rows = document.querySelectorAll('#pinjaman-tbody tr[data-search]');
            const counter = document.getElementById('visible-count');
            const tabs = document.querySelectorAll('.filter-tab');
            let activeFilter = 'all';
            let searchVal = '';

            function applyFilters() {
                let visible = 0;
                rows.forEach(r => {
                    const matchSearch = r.dataset.search.includes(searchVal);
                    const matchFilter = activeFilter === 'all' || r.dataset.status === activeFilter;
                    const show = matchSearch && matchFilter;
                    r.style.display = show ? '' : 'none';
                    if (show) visible++;
                });
                counter.textContent = visible;
            }

            document.getElementById('search-input').addEventListener('input', e => {
                searchVal = e.target.value.toLowerCase();
                applyFilters();
            });

            tabs.forEach(tab => {
                tab.addEventListener('click', () => {
                    tabs.forEach(t => t.className = 'filter-tab');
                    activeFilter = tab.dataset.filter;
                    const cls = { all: 'active', ok: 'active-ok', late: 'active-late' }[activeFilter];
                    tab.classList.add(cls);
                    applyFilters();
                });
            });
        });
    </script>

</x-app-layout>