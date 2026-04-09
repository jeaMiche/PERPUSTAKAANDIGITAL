<x-app-layout>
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

        body {
            font-family: 'DM Sans', sans-serif !important;
            background: var(--paper) !important;
        }

        .auth-wrap {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        .auth-bg-lines {
            position: fixed;
            inset: 0;
            background-image:
                repeating-linear-gradient(0deg, transparent, transparent 79px, var(--sand) 79px, var(--sand) 80px),
                repeating-linear-gradient(90deg, transparent, transparent 79px, var(--sand) 79px, var(--sand) 80px);
            opacity: .3;
            pointer-events: none;
            z-index: 0;
        }

        .auth-card {
            background: #fff;
            border: 1px solid var(--sand);
            border-radius: 2rem;
            padding: 3rem;
            width: 100%;
            max-width: 480px;
            position: relative;
            z-index: 1;
            box-shadow: 0 24px 64px rgba(15, 14, 13, .08);
            margin: 2rem 0;
        }

        .auth-logo {
            display: flex;
            align-items: center;
            gap: .65rem;
            text-decoration: none;
            margin-bottom: 2.5rem;
        }

        .auth-logo-icon {
            width: 40px;
            height: 40px;
            background: var(--ink);
            border-radius: .75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold);
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .auth-logo-text {
            font-family: 'DM Serif Display', serif;
            font-size: 1.2rem;
            color: var(--ink);
            letter-spacing: -.02em;
        }

        .auth-logo-text span {
            color: var(--accent);
        }

        .auth-title {
            font-family: 'DM Serif Display', serif;
            font-size: 1.9rem;
            color: var(--ink);
            letter-spacing: -.02em;
            margin-bottom: .4rem;
            line-height: 1.2;
        }

        .auth-title em {
            font-style: italic;
            color: var(--accent);
        }

        .auth-sub {
            font-size: .82rem;
            color: var(--muted);
            margin-bottom: 2rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            font-size: .7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: var(--muted);
            margin-bottom: .5rem;
        }

        .form-input {
            width: 100%;
            padding: .85rem 1.1rem;
            background: var(--paper);
            border: 1.5px solid var(--sand);
            border-radius: .85rem;
            font-size: .88rem;
            color: var(--ink);
            font-family: 'DM Sans', sans-serif;
            outline: none;
            transition: var(--trans);
        }

        .form-input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(192, 57, 43, .08);
            background: #fff;
        }

        .form-input::placeholder {
            color: var(--muted);
        }

        .form-input.error {
            border-color: var(--accent);
            background: #fdecea;
        }

        textarea.form-input {
            resize: vertical;
            min-height: 80px;
        }

        .form-error {
            font-size: .72rem;
            color: var(--accent);
            margin-top: .4rem;
            font-weight: 500;
        }

        .section-divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 1.5rem 0 1.25rem;
        }

        .section-divider::before,
        .section-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--sand);
        }

        .section-divider span {
            font-size: .65rem;
            color: var(--muted);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .12em;
            white-space: nowrap;
        }

        /* Role Selector */
        .role-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .role-card {
            border: 1.5px solid var(--sand);
            border-radius: .85rem;
            padding: .9rem 1rem;
            cursor: pointer;
            display: flex;
            align-items: flex-start;
            gap: .65rem;
            transition: var(--trans);
            background: var(--paper);
            position: relative;
        }

        .role-card:hover {
            border-color: var(--muted);
        }

        .role-card.active {
            border-color: var(--accent);
            background: #fdecea;
        }

        .role-card input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .role-dot {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            border: 2px solid var(--sand);
            flex-shrink: 0;
            margin-top: 2px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: var(--trans);
        }

        .role-card.active .role-dot {
            border-color: var(--accent);
            background: var(--accent);
        }

        .role-dot::after {
            content: '';
            width: 7px;
            height: 7px;
            background: #fff;
            border-radius: 50%;
            display: none;
        }

        .role-card.active .role-dot::after {
            display: block;
        }

        .role-icon {
            font-size: 1.3rem;
            line-height: 1;
            flex-shrink: 0;
        }

        .role-info .role-name {
            font-size: .85rem;
            font-weight: 600;
            color: var(--ink);
            line-height: 1.2;
        }

        .role-info .role-desc {
            font-size: .7rem;
            color: var(--muted);
            margin-top: 3px;
            line-height: 1.4;
        }

        .btn-submit {
            width: 100%;
            padding: .95rem;
            background: var(--ink);
            color: #fff;
            border: none;
            border-radius: .9rem;
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .1em;
            text-transform: uppercase;
            cursor: pointer;
            transition: var(--trans);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .6rem;
            font-family: 'DM Sans', sans-serif;
            margin-top: 1.75rem;
        }

        .btn-submit:hover {
            background: var(--accent);
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(192, 57, 43, .25);
        }

        .auth-divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 1.5rem 0;
        }

        .auth-divider::before,
        .auth-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--sand);
        }

        .auth-divider span {
            font-size: .7rem;
            color: var(--muted);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .1em;
        }

        .auth-link {
            display: block;
            text-align: center;
            font-size: .82rem;
            color: var(--muted);
            text-decoration: none;
            transition: color .2s;
        }

        .auth-link:hover {
            color: var(--ink);
        }

        .auth-link span {
            color: var(--accent);
            font-weight: 600;
        }

        @media (max-width: 480px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .role-grid {
                grid-template-columns: 1fr;
            }

            .auth-card {
                padding: 2rem 1.5rem;
            }
        }
    </style>


    <div class="auth-wrap">
        <div class="auth-card">
            <h1 class="auth-title">Tambah Anggota<br><em>Perpustakaan.</em></h1>
            <p class="auth-sub">Daun akun anggota baru melalui panel admin.</p>

            <form method="POST" action="{{ route('admin.anggota.store') }}">
                @csrf

                <div class="section-divider"><span>Data Diri</span></div>

                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input class="form-input" type="text" name="nama_lengkap" required autofocus />
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">NIS</label>
                        <input class="form-input" type="text" name="nis" required />
                    </div>
                    <div class="form-group">
                        <label class="form-label">Kelas</label>
                        <input class="form-input" type="text" name="kelas" required />
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Alamat</label>
                    <textarea class="form-input" name="alamat" required></textarea>
                </div>

                <div class="section-divider"><span>Info Akun</span></div>

                <div class="form-group">
                    <label class="form-label">Username</label>
                    <input class="form-input" type="text" name="username" required />
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input class="form-input" type="password" name="password" required />
                    </div>
                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password</label>
                        <input class="form-input" type="password" name="password_confirmation" required />
                    </div>
                </div>

                <input type="hidden" name="role" value="user">

                <button type="submit" class="btn-submit">
                    <ion-icon name="person-add"></ion-icon>
                    Simpan Anggota Baru
                </button>

                <a href="{{ route('admin.anggota.index') }}" class="auth-link" style="margin-top: 1rem;">
                    <span>Kembali ke Daftar</span>
                </a>
            </form>
        </div>
    </div>
</x-app-layout>