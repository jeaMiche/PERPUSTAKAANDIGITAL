<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PERPUS</title>
    <link rel="icon" type="image/png" href="{{ asset('images/skirk.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --ink:#0f0e0d; --paper:#faf8f5; --cream:#f2ede5; --sand:#e8e0d4;
            --muted:#9b8f82; --accent:#c0392b; --teal:#0d6e6e; --gold:#c9a84c;
            --card-r:1.5rem; --trans:all .3s cubic-bezier(.4,0,.2,1);
        }
        body { font-family:'DM Sans',sans-serif; background:var(--paper); color:var(--ink); }

        /* NAVBAR */
        .navbar {
            background:rgba(250,248,245,.95); border-bottom:1px solid var(--sand);
            backdrop-filter:blur(12px); padding:0 2.5rem; height:64px;
            display:flex; align-items:center; justify-content:space-between;
            position:sticky; top:0; z-index:50;
        }
        .navbar-left h1 { font-family:'DM Serif Display',serif; font-size:1.35rem; color:var(--ink); letter-spacing:-.02em; }
        .navbar-left p { font-size:.75rem; color:var(--muted); margin-top:.1rem; }
        .navbar-right { display:flex; align-items:center; gap:.6rem; }
        .btn-login {
            font-size:.72rem; font-weight:700; letter-spacing:.06em; text-transform:uppercase;
            color:var(--ink); text-decoration:none; padding:.5rem 1.1rem;
            border-radius:99px; border:1.5px solid var(--sand); transition:var(--trans);
        }
        .btn-login:hover { background:var(--ink); color:#fff; border-color:var(--ink); }
        .btn-register {
            font-size:.72rem; font-weight:700; letter-spacing:.06em; text-transform:uppercase;
            color:#fff; text-decoration:none; padding:.5rem 1.1rem;
            border-radius:99px; background:var(--accent); transition:var(--trans);
        }
        .btn-register:hover { background:#a93226; }

        /* MAIN */
        .main { max-width:1280px; margin:0 auto; padding:3rem 2.5rem 5rem; }

        /* SEARCH */
        .search-wrap { max-width:36rem; margin:0 auto 3rem; position:relative; }
        .search-wrap input {
            width:100%; padding:.95rem 1.25rem .95rem 3.25rem; background:#fff;
            border:1.5px solid var(--sand); border-radius:99px; font-size:.9rem;
            color:var(--ink); font-family:'DM Sans',sans-serif; transition:var(--trans); outline:none;
        }
        .search-wrap input:focus { border-color:var(--accent); box-shadow:0 0 0 3px rgba(192,57,43,.08); }
        .search-wrap input::placeholder { color:var(--muted); }
        .search-wrap .s-icon { position:absolute; left:1.1rem; top:50%; transform:translateY(-50%); color:var(--muted); font-size:1.1rem; pointer-events:none; transition:color .2s; }
        .search-wrap:focus-within .s-icon { color:var(--accent); }
        .search-wrap .s-btn {
            position:absolute; right:.45rem; top:50%; transform:translateY(-50%);
            background:var(--ink); color:#fff; border:none; border-radius:99px;
            padding:.5rem 1.2rem; font-size:.7rem; font-weight:700;
            letter-spacing:.08em; text-transform:uppercase; cursor:pointer; transition:var(--trans);
        }
        .search-wrap .s-btn:hover { background:var(--accent); }

        /* SECTION RULE */
        .section-rule { display:flex; align-items:center; gap:1rem; margin-bottom:2rem; }
        .section-rule span { font-family:'DM Serif Display',serif; font-size:.8rem; color:var(--muted); white-space:nowrap; font-style:italic; }
        .section-rule::before,.section-rule::after { content:''; flex:1; height:1px; background:var(--sand); }

        /* BOOK CARDS */
        .books-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(280px,1fr)); gap:1.5rem; }
        .book-card {
            background:#fff; border:1px solid var(--sand); border-radius:var(--card-r);
            padding:1.8rem; display:flex; flex-direction:column;
            transition:var(--trans); position:relative; overflow:hidden;
        }
        .book-card:hover { transform:translateY(-5px); box-shadow:0 24px 48px rgba(15,14,13,.09); border-color:transparent; }
        .book-card::before {
            content:''; position:absolute; left:0; top:0; bottom:0; width:4px;
            background:var(--accent); transform:scaleY(0); transform-origin:bottom;
            transition:transform .4s ease; border-radius:0 2px 2px 0;
        }
        .book-card:hover::before { transform:scaleY(1); }
        .book-top { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:1.25rem; }
        .book-num { font-family:'DM Serif Display',serif; font-size:.75rem; font-style:italic; color:var(--muted); letter-spacing:.06em; }
        .book-stock-badge { font-size:.6rem; font-weight:700; text-transform:uppercase; letter-spacing:.1em; padding:.3rem .75rem; border-radius:99px; }
        .stock-ok   { background:#e6f5f2; color:#0d6e6e; border:1px solid #b8e0d9; }
        .stock-low  { background:#fdf6e3; color:#c9a84c; border:1px solid #f0dca0; }
        .stock-none { background:#fdecea; color:#c0392b; border:1px solid #f5c0bb; }
        .book-title { font-family:'DM Serif Display',serif; font-size:1.2rem; color:var(--ink); line-height:1.35; margin-bottom:.4rem; transition:color .2s; }
        .book-card:hover .book-title { color:var(--accent); }
        .book-author { font-size:.72rem; font-weight:600; color:var(--muted); text-transform:uppercase; letter-spacing:.15em; margin-bottom:1.4rem; }
        .book-meta { display:grid; grid-template-columns:1fr 1fr; gap:.6rem; margin-bottom:1.5rem; }
        .meta-item { background:var(--paper); border:1px solid var(--sand); border-radius:.75rem; padding:.75rem; }
        .meta-lbl { font-size:.6rem; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:.1em; margin-bottom:.2rem; }
        .meta-val { font-size:.8rem; font-weight:600; color:var(--ink); white-space:nowrap; overflow:hidden; text-overflow:ellipsis; }
        .borrow-btn {
            width:100%; padding:.85rem; background:var(--ink); color:#fff; border:none;
            border-radius:.9rem; font-size:.7rem; font-weight:700; letter-spacing:.12em;
            text-transform:uppercase; cursor:pointer; transition:var(--trans);
            display:flex; align-items:center; justify-content:center; gap:.5rem; margin-top:auto;
        }
        .borrow-btn:hover { background:var(--accent); }
        .borrow-btn ion-icon { font-size:.95rem; color:var(--gold); }
        .borrow-btn-disabled {
            width:100%; padding:.85rem; background:var(--cream); color:var(--muted);
            border:1.5px dashed var(--sand); border-radius:.9rem; font-size:.7rem;
            font-weight:700; letter-spacing:.12em; text-transform:uppercase;
            display:flex; align-items:center; justify-content:center; gap:.5rem;
            cursor:not-allowed; margin-top:auto;
        }
        .empty-state {
            grid-column:1/-1; text-align:center; padding:6rem 2rem; background:#fff;
            border:2px dashed var(--sand); border-radius:calc(var(--card-r)*2);
        }
        .empty-icon { font-size:4rem; color:var(--sand); display:block; margin-bottom:1rem; }
        .empty-title { font-family:'DM Serif Display',serif; font-size:1.5rem; color:var(--ink); margin-bottom:.5rem; }
        .empty-sub { font-size:.85rem; color:var(--muted); }

        /* MODAL */
        .modal-overlay {
            position:fixed; inset:0; background:rgba(15,14,13,.55);
            backdrop-filter:blur(4px); z-index:200;
            display:flex; align-items:center; justify-content:center; padding:1.5rem;
            opacity:0; pointer-events:none; transition:opacity .25s ease;
        }
        .modal-overlay.open { opacity:1; pointer-events:all; }
        .modal {
            background:var(--paper); border-radius:2rem; padding:2.5rem;
            max-width:400px; width:100%; text-align:center; position:relative;
            transform:translateY(20px) scale(.97);
            transition:transform .3s cubic-bezier(.34,1.56,.64,1);
        }
        .modal-overlay.open .modal { transform:translateY(0) scale(1); }
        .modal-icon {
            width:60px; height:60px; background:#fdecea; border-radius:50%;
            display:flex; align-items:center; justify-content:center;
            font-size:1.6rem; color:var(--accent); margin:0 auto 1.25rem;
        }
        .modal-title { font-family:'DM Serif Display',serif; font-size:1.4rem; color:var(--ink); margin-bottom:.5rem; }
        .modal-desc { font-size:.82rem; color:var(--muted); line-height:1.65; margin-bottom:1.75rem; }
        .modal-btns { display:flex; flex-direction:column; gap:.75rem; }
        .modal-btn-primary {
            display:flex; align-items:center; justify-content:center; gap:.6rem;
            background:var(--ink); color:#fff; text-decoration:none; padding:.85rem;
            border-radius:.9rem; font-size:.75rem; font-weight:700;
            letter-spacing:.08em; text-transform:uppercase; transition:var(--trans);
        }
        .modal-btn-primary:hover { background:var(--accent); }
        .modal-btn-secondary {
            display:flex; align-items:center; justify-content:center; gap:.6rem;
            background:var(--cream); color:var(--ink); text-decoration:none; padding:.85rem;
            border-radius:.9rem; font-size:.75rem; font-weight:700; letter-spacing:.08em;
            text-transform:uppercase; border:1.5px solid var(--sand); transition:var(--trans);
        }
        .modal-btn-secondary:hover { background:var(--sand); }
        .modal-close {
            position:absolute; top:1rem; right:1rem; width:32px; height:32px;
            border-radius:50%; background:var(--cream); border:none; cursor:pointer;
            display:flex; align-items:center; justify-content:center;
            color:var(--muted); font-size:1rem; transition:var(--trans);
        }
        .modal-close:hover { background:var(--sand); color:var(--ink); }
    </style>
</head>
<body>

    {{-- NAVBAR --}}
    <nav class="navbar">
        <div class="navbar-left">
            <h1>Book Catalogue</h1>
            <p>Perpustakaan Digital</p>
        </div>
        <div class="navbar-right">
            <a href="{{ route('login') }}" class="btn-login">Masuk</a>
            <a href="{{ route('register') }}" class="btn-register">Daftar</a>
        </div>
    </nav>

    {{-- MAIN --}}
    <div class="main">

        {{-- SEARCH --}}
        <form action="/" method="GET" class="search-wrap">
            <ion-icon name="search" class="s-icon"></ion-icon>
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari judul buku atau pengarang…">
            <button type="submit" class="s-btn">Cari</button>
        </form>

        <div class="section-rule">
            <span>{{ request('search') ? 'hasil pencarian: "'.request('search').'"' : 'koleksi buku' }}</span>
        </div>

        {{-- BOOKS --}}
        <div class="books-grid">
            @forelse($buku as $b)
            <div class="book-card">
                <div class="book-top">
                    <span class="book-num">#{{ str_pad($b->id_buku, 4, '0', STR_PAD_LEFT) }}</span>
                    @if($b->stok > 2)
                        <span class="book-stock-badge stock-ok">Stok: {{ $b->stok }}</span>
                    @elseif($b->stok > 0)
                        <span class="book-stock-badge stock-low">Stok: {{ $b->stok }}</span>
                    @else
                        <span class="book-stock-badge stock-none">Habis</span>
                    @endif
                </div>
                <h4 class="book-title">{{ $b->judul_buku }}</h4>
                <p class="book-author">By {{ $b->pengarang }}</p>
                <div class="book-meta">
                    <div class="meta-item">
                        <p class="meta-lbl">Penerbit</p>
                        <p class="meta-val" title="{{ $b->penerbit }}">{{ $b->penerbit }}</p>
                    </div>
                    <div class="meta-item">
                        <p class="meta-lbl">Tahun</p>
                        <p class="meta-val">{{ $b->tahun_terbit }}</p>
                    </div>
                </div>
                @if($b->stok > 0)
                    <button class="borrow-btn" onclick="showModal()">
                        <ion-icon name="flash"></ion-icon>
                        Pinjam Sekarang
                    </button>
                @else
                    <div class="borrow-btn-disabled">
                        <ion-icon name="remove-circle"></ion-icon>
                        Stok Habis
                    </div>
                @endif
            </div>
            @empty
            <div class="empty-state">
                <ion-icon name="library-outline" class="empty-icon"></ion-icon>
                <p class="empty-title">Belum Ada Koleksi</p>
                <p class="empty-sub">{{ request('search') ? 'Tidak ada buku yang cocok dengan pencarian Anda.' : 'Koleksi buku belum tersedia saat ini.' }}</p>
            </div>
            @endforelse
        </div>

    </div>

    {{-- MODAL --}}
    <div class="modal-overlay" id="loginModal">
        <div class="modal">
            <button class="modal-close" onclick="closeModal()">
                <ion-icon name="close"></ion-icon>
            </button>
            <div class="modal-icon"><ion-icon name="lock-closed"></ion-icon></div>
            <h3 class="modal-title">Login Dulu, Yuk!</h3>
            <p class="modal-desc">Untuk meminjam buku, kamu perlu login atau daftar akun terlebih dahulu.</p>
            <div class="modal-btns">
                <a href="{{ route('login') }}" class="modal-btn-primary">
                    <ion-icon name="log-in"></ion-icon> Masuk ke Akun
                </a>
                <a href="{{ route('register') }}" class="modal-btn-secondary">
                    <ion-icon name="person-add"></ion-icon> Daftar Akun Baru
                </a>
            </div>
        </div>
    </div>

    <script>
        function showModal() {
            document.getElementById('loginModal').classList.add('open');
            document.body.style.overflow = 'hidden';
        }
        function closeModal() {
            document.getElementById('loginModal').classList.remove('open');
            document.body.style.overflow = '';
        }
        document.getElementById('loginModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
    </script>
</body>
</html>