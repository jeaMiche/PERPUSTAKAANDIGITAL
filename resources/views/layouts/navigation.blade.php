<nav x-data="{ open: false }" style="
    background: rgba(250,248,245,.95);
    border-bottom: 1px solid #e8e0d4;
    backdrop-filter: blur(12px);
    position: sticky;
    top: 0;
    z-index: 50;
    font-family: 'DM Sans', sans-serif;
">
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
            --trans: all .3s cubic-bezier(.4, 0, .2, 1);
        }

        .nav-inner {
            max-width: 80rem;
            margin: 0 auto;
            padding: 0 2rem;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .nav-logo {
            display: flex;
            align-items: center;
            gap: .6rem;
            text-decoration: none;
        }

        .nav-logo-icon {
            width: 36px;
            height: 36px;
            background: var(--ink);
            border-radius: .65rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold);
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .nav-logo-text {
            font-family: 'DM Serif Display', serif;
            font-size: 1.1rem;
            color: var(--ink);
            letter-spacing: -.02em;
        }

        .nav-logo-text span { color: var(--accent); }

        .nav-link {
            font-size: .72rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--muted);
            text-decoration: none;
            padding: .4rem .75rem;
            border-radius: .6rem;
            transition: var(--trans);
        }

        .nav-link:hover { color: var(--ink); background: var(--cream); }
        .nav-link.active { color: var(--ink); background: var(--cream); }

        .nav-right {
            display: flex;
            align-items: center;
            gap: .75rem;
        }

        .nav-user {
            display: flex;
            align-items: center;
            gap: .6rem;
            padding: .4rem .9rem;
            border: 1.5px solid var(--sand);
            border-radius: 99px;
            cursor: pointer;
            background: #fff;
            transition: var(--trans);
            position: relative;
        }

        .nav-user:hover { border-color: var(--ink); }

        .nav-user-avatar {
            width: 28px;
            height: 28px;
            background: var(--ink);
            color: var(--gold);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'DM Serif Display', serif;
            font-size: .8rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .nav-user-name { font-size: .78rem; font-weight: 600; color: var(--ink); }
        .nav-user-role { font-size: .6rem; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: var(--muted); }
        .nav-chevron { color: var(--muted); font-size: .9rem; transition: transform .2s; }

        .nav-dropdown {
            position: absolute;
            top: calc(100% + .6rem);
            right: 0;
            background: #fff;
            border: 1px solid var(--sand);
            border-radius: 1.1rem;
            padding: .5rem;
            min-width: 180px;
            box-shadow: 0 12px 32px rgba(15,14,13,.1);
            display: none;
            z-index: 100;
        }

        .nav-dropdown.show { display: block; }

        .nav-dropdown-item {
            display: flex;
            align-items: center;
            gap: .6rem;
            padding: .65rem .9rem;
            border-radius: .65rem;
            font-size: .8rem;
            font-weight: 600;
            color: var(--ink);
            text-decoration: none;
            transition: var(--trans);
            cursor: pointer;
            width: 100%;
            border: none;
            background: none;
            text-align: left;
            font-family: 'DM Sans', sans-serif;
        }

        .nav-dropdown-item:hover { background: var(--cream); }
        .nav-dropdown-item ion-icon { font-size: 1rem; color: var(--muted); }
        .nav-dropdown-divider { height: 1px; background: var(--sand); margin: .4rem 0; }
        .nav-dropdown-item.danger { color: var(--accent); }
        .nav-dropdown-item.danger ion-icon { color: var(--accent); }
        .nav-dropdown-item.danger:hover { background: #fdecea; }

        .role-badge {
            font-size: .55rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .1em;
            padding: .2rem .55rem;
            border-radius: 99px;
        }

        .role-admin { background: #fdecea; color: var(--accent); border: 1px solid #f5c0bb; }
        .role-siswa { background: #e6f5f2; color: var(--teal); border: 1px solid #b8e0d9; }

        .hamburger {
            display: none;
            width: 36px;
            height: 36px;
            border: 1.5px solid var(--sand);
            border-radius: .65rem;
            align-items: center;
            justify-content: center;
            background: #fff;
            cursor: pointer;
            color: var(--muted);
            font-size: 1.2rem;
            transition: var(--trans);
        }

        .hamburger:hover { background: var(--ink); color: #fff; border-color: var(--ink); }

        .mobile-menu {
            display: none;
            border-top: 1px solid var(--sand);
            padding: 1rem 1.5rem 1.25rem;
            background: var(--paper);
        }

        .mobile-menu.open { display: block; }

        .mobile-nav-link {
            display: flex;
            align-items: center;
            gap: .6rem;
            padding: .75rem .9rem;
            border-radius: .75rem;
            font-size: .82rem;
            font-weight: 600;
            color: var(--ink);
            text-decoration: none;
            transition: var(--trans);
            margin-bottom: .25rem;
        }

        .mobile-nav-link:hover { background: var(--cream); }
        .mobile-nav-link ion-icon { font-size: 1rem; color: var(--muted); }
        .mobile-divider { height: 1px; background: var(--sand); margin: .75rem 0; }

        .mobile-user-info { padding: .5rem .9rem; margin-bottom: .5rem; }
        .mobile-user-name { font-weight: 700; font-size: .9rem; color: var(--ink); }
        .mobile-user-sub { font-size: .72rem; color: var(--muted); margin-top: .1rem; }

        @media(max-width: 640px) {
            .nav-desktop { display: none !important; }
            .hamburger { display: flex; }
        }
    </style>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <div class="nav-inner">
        {{-- LEFT: Logo + Links --}}
        <div class="nav-left">
            <a href="{{ route('dashboard') }}" class="nav-logo">
                <div class="nav-logo-icon">
                    <ion-icon name="library"></ion-icon>
                </div>
                <span class="nav-logo-text">Pustaka<span>Digital</span></span>
            </a>

            <div class="nav-desktop" style="display:flex;align-items:center;gap:.25rem;">
                <a href="{{ route('dashboard') }}"
                    class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <ion-icon name="grid-outline" style="vertical-align:middle;margin-right:.25rem;"></ion-icon>
                    Dashboard
                </a>

                @if(Auth::user()->role == 'siswa')
                    <a href="{{ route('peminjaman.riwayat') }}"
                        class="nav-link {{ request()->routeIs('peminjaman.riwayat') ? 'active' : '' }}">
                        <ion-icon name="time-outline" style="vertical-align:middle;margin-right:.25rem;"></ion-icon>
                        Riwayat
                    </a>
                @endif

                @if(Auth::user()->role == 'admin')
                    <a href="{{ route('buku.index') }}"
                        class="nav-link {{ request()->routeIs('buku.*') ? 'active' : '' }}">
                        <ion-icon name="book-outline" style="vertical-align:middle;margin-right:.25rem;"></ion-icon>
                        Kelola Buku
                    </a>

                    <a href="{{ route('admin.anggota') }}"
                        class="nav-link {{ request()->routeIs('admin.anggota*') ? 'active' : '' }}">
                        <ion-icon name="people-outline" style="vertical-align:middle;margin-right:.25rem;"></ion-icon>
                        Kelola Anggota
                    </a>

                    <a href="{{ route('admin.pinjaman') }}"
                        class="nav-link {{ request()->routeIs('admin.pinjaman') ? 'active' : '' }}">
                        <ion-icon name="swap-horizontal-outline" style="vertical-align:middle;margin-right:.25rem;"></ion-icon>
                        Peminjaman
                    </a>
                @endif
            </div>
        </div>

        {{-- RIGHT: User Dropdown --}}
        <div class="nav-right nav-desktop">
            @php $namaAwal = strtoupper(substr(Auth::user()->nama_lengkap ?? Auth::user()->username, 0, 1)); @endphp
            <div class="nav-user" id="userDropdownBtn">
                <div class="nav-user-avatar">{{ $namaAwal }}</div>
                <div>
                    <div class="nav-user-name">{{ Auth::user()->username }}</div>
                    <div class="nav-user-role">{{ Auth::user()->role }}</div>
                </div>
                <ion-icon name="chevron-down" class="nav-chevron"></ion-icon>

                <div class="nav-dropdown" id="userDropdown">
                    <div style="padding:.5rem .9rem .75rem; border-bottom:1px solid var(--sand); margin-bottom:.4rem;">
                        <div style="font-size:.78rem;font-weight:700;color:var(--ink);">{{ Auth::user()->nama_lengkap }}</div>
                        <div style="margin-top:.3rem;">
                            <span class="role-badge {{ Auth::user()->role == 'admin' ? 'role-admin' : 'role-siswa' }}">
                                {{ Auth::user()->role }}
                            </span>
                        </div>
                    </div>

                    <a href="{{ route('profile.edit') }}" class="nav-dropdown-item">
                        <ion-icon name="person-outline"></ion-icon> Profil Saya
                    </a>

                    <div class="nav-dropdown-divider"></div>

                    <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                        @csrf
                        <button type="submit" class="nav-dropdown-item danger">
                            <ion-icon name="log-out-outline"></ion-icon>
                            <span>Keluar Aplikasi</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- HAMBURGER (mobile) --}}
        <button class="hamburger" id="hamburgerBtn">
            <ion-icon name="menu-outline"></ion-icon>
        </button>
    </div>

    {{-- MOBILE MENU --}}
    <div class="mobile-menu" id="mobileMenu">
        <div class="mobile-user-info">
            <div class="mobile-user-name">{{ Auth::user()->nama_lengkap }}</div>
            <div class="mobile-user-sub">@{{ Auth::user()->username }} •
                <span class="role-badge {{ Auth::user()->role == 'admin' ? 'role-admin' : 'role-siswa' }}">
                    {{ Auth::user()->role }}
                </span>
            </div>
        </div>

        <div class="mobile-divider"></div>

        <a href="{{ route('dashboard') }}" class="mobile-nav-link">
            <ion-icon name="grid-outline"></ion-icon> Dashboard
        </a>

        @if(Auth::user()->role == 'siswa')
            <a href="{{ route('peminjaman.riwayat') }}" class="mobile-nav-link">
                <ion-icon name="time-outline"></ion-icon> Riwayat Peminjaman
            </a>
        @endif

        @if(Auth::user()->role == 'admin')
            <a href="{{ route('buku.index') }}" class="mobile-nav-link">
                <ion-icon name="book-outline"></ion-icon> Kelola Buku
            </a>
            <a href="{{ route('admin.anggota') }}" class="mobile-nav-link">
                <ion-icon name="people-outline"></ion-icon> Kelola Anggota
            </a>
            <a href="{{ route('admin.pinjaman') }}" class="mobile-nav-link">
                <ion-icon name="swap-horizontal-outline"></ion-icon> Peminjaman
            </a>
        @endif

        <div class="mobile-divider"></div>

        <a href="{{ route('profile.edit') }}" class="mobile-nav-link">
            <ion-icon name="person-outline"></ion-icon> Profil Saya
        </a>

        <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
            @csrf
            <button type="submit" class="mobile-nav-link"
                style="width:100%; border:none; background:none; color:var(--accent);">
                <ion-icon name="log-out-outline" style="color:var(--accent);"></ion-icon>
                <span>Logout</span>
            </button>
        </form>
    </div>

    <script>
        const btn = document.getElementById('userDropdownBtn');
        const dropdown = document.getElementById('userDropdown');
        if (btn && dropdown) {
            btn.addEventListener('click', e => {
                e.stopPropagation();
                dropdown.classList.toggle('show');
            });
            document.addEventListener('click', () => dropdown.classList.remove('show'));
        }

        const hamburger = document.getElementById('hamburgerBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        if (hamburger && mobileMenu) {
            hamburger.addEventListener('click', () => mobileMenu.classList.toggle('open'));
        }
    </script>
</nav>