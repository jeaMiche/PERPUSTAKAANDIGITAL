<x-guest-layout>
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

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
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
            padding: 2.5rem;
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
            padding: 3.5rem;
            width: 100%;
            max-width: 500px;
            position: relative;
            z-index: 1;
            box-shadow: 0 24px 64px rgba(15, 14, 13, .08);
        }

        /* LOGO */
        .auth-logo {
            display: flex;
            align-items: center;
            gap: .75rem;
            text-decoration: none;
            margin-bottom: 3rem;
        }

        .auth-logo-icon {
            width: 44px;
            height: 44px;
            background: var(--ink);
            border-radius: .85rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gold);
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        .auth-logo-text {
            font-family: 'DM Serif Display', serif;
            font-size: 1.25rem;
            color: var(--ink);
            letter-spacing: -.02em;
        }

        .auth-logo-text span {
            color: var(--accent);
        }

        /* HEADING */
        .auth-title {
            font-family: 'DM Serif Display', serif;
            font-size: 2.2rem;
            color: var(--ink);
            letter-spacing: -.02em;
            margin-bottom: .5rem;
            line-height: 1.2;
        }

        .auth-title em {
            font-style: italic;
            color: var(--accent);
        }

        .auth-sub {
            font-size: .85rem;
            color: var(--muted);
            margin-bottom: 2.5rem;
            line-height: 1.6;
        }

        /* FORM */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-size: .7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: var(--muted);
            margin-bottom: .6rem;
        }

        .form-input {
            width: 100%;
            padding: .95rem 1.2rem;
            background: var(--paper);
            border: 1.5px solid var(--sand);
            border-radius: .9rem;
            font-size: .9rem;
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

        .form-error {
            font-size: .72rem;
            color: var(--accent);
            margin-top: .45rem;
            font-weight: 500;
        }

        /* REMEMBER */
        .remember-row {
            display: flex;
            align-items: center;
            gap: .65rem;
            margin-bottom: 2rem;
        }

        .remember-row input[type="checkbox"] {
            width: 17px;
            height: 17px;
            accent-color: var(--accent);
            cursor: pointer;
        }

        .remember-row label {
            font-size: .82rem;
            color: var(--muted);
            cursor: pointer;
        }

        /* BUTTON */
        .btn-submit {
            width: 100%;
            padding: 1rem;
            background: var(--ink);
            color: #fff;
            border: none;
            border-radius: .9rem;
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .12em;
            text-transform: uppercase;
            cursor: pointer;
            transition: var(--trans);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .6rem;
            font-family: 'DM Sans', sans-serif;
            margin-bottom: 1.75rem;
        }

        .btn-submit:hover {
            background: var(--accent);
            transform: translateY(-1px);
            box-shadow: 0 8px 24px rgba(192, 57, 43, .25);
        }

        /* DIVIDER */
        .auth-divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.75rem;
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

        /* LINK */
        .auth-link {
            display: block;
            text-align: center;
            font-size: .85rem;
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

        /* ALERT */
        .alert-status {
            background: #e6f5f2;
            color: var(--teal);
            border: 1px solid #b8e0d9;
            border-radius: .75rem;
            padding: .85rem 1.1rem;
            font-size: .82rem;
            margin-bottom: 1.75rem;
        }
    </style>

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <div class="auth-wrap">
        <div class="auth-bg-lines"></div>
        <div class="auth-card">

            <a href="/" class="auth-logo">
                <div class="auth-logo-icon" style="padding:0;overflow:hidden;">
                    <img src="{{ asset('images/skirk.png') }}" alt="Logo"
                        style="width:100%;height:100%;object-fit:cover;border-radius:.75rem;">
                </div>
                <span class="auth-logo-text">Pustaka<span>Digital</span></span>
            </a>

            <h1 class="auth-title">Selamat<br><em>datang kembali.</em></h1>
            <p class="auth-sub">Masuk untuk mengakses koleksi buku perpustakaan.</p>

            @if (session('status'))
            <div class="alert-status">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="username">Username</label>
                    <input id="username"
                        class="form-input {{ $errors->has('username') ? 'error' : '' }}"
                        type="text"
                        name="username"
                        value="{{ old('username') }}"
                        placeholder="Masukkan username kamu"
                        required autofocus autocomplete="username" />
                    @if($errors->has('username'))
                    <p class="form-error">{{ $errors->first('username') }}</p>
                    @endif
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input id="password"
                        class="form-input {{ $errors->has('password') ? 'error' : '' }}"
                        type="password"
                        name="password"
                        placeholder="Masukkan password kamu"
                        required autocomplete="current-password" />
                    @if($errors->has('password'))
                    <p class="form-error">{{ $errors->first('password') }}</p>
                    @endif
                </div>

                <div class="remember-row">
                    <input id="remember_me" type="checkbox" name="remember">
                    <label for="remember_me">Ingat saya</label>
                </div>

                <button type="submit" class="btn-submit">
                    <ion-icon name="log-in"></ion-icon>
                    Masuk Sekarang
                </button>
            </form>

            <div class="auth-divider"><span>atau</span></div>

            <a href="{{ route('register') }}" class="auth-link">
                Belum punya akun? <span>Daftar sekarang</span>
            </a>

        </div>
    </div>
</x-guest-layout>