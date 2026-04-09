<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="header-title">Profil Saya</h2>
                <p class="header-sub">Kelola informasi akun kamu</p>
            </div>
            <div class="hidden md:block">
                <div class="date-badge">{{ now()->format('l, d F Y') }}</div>
            </div>
        </div>
    </x-slot>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600;700&display=swap');
        :root {
            --ink:#0f0e0d; --paper:#faf8f5; --cream:#f2ede5; --sand:#e8e0d4;
            --muted:#9b8f82; --accent:#c0392b; --teal:#0d6e6e; --gold:#c9a84c;
            --card-r:1.5rem; --trans:all .3s cubic-bezier(.4,0,.2,1);
        }
        .lib-page,.lib-page *{font-family:'DM Sans',sans-serif;box-sizing:border-box;}
        .lib-page{background:var(--paper);min-height:100vh;padding:3rem 0 5rem;}
        .header-title{font-family:'DM Serif Display',serif;font-size:2rem;color:var(--ink);letter-spacing:-.02em;}
        .header-sub{font-size:.8rem;color:var(--muted);margin-top:.2rem;font-weight:500;}
        .date-badge{font-size:.75rem;font-weight:700;color:var(--ink);background:var(--cream);padding:.3rem .9rem;border-radius:99px;border:1px solid var(--sand);}
        .section-rule{display:flex;align-items:center;gap:1rem;margin-bottom:2rem;}
        .section-rule span{font-family:'DM Serif Display',serif;font-size:.8rem;color:var(--muted);white-space:nowrap;font-style:italic;}
        .section-rule::before,.section-rule::after{content:'';flex:1;height:1px;background:var(--sand);}
        .profile-grid{display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;align-items:start;}
        @media(max-width:900px){.profile-grid{grid-template-columns:1fr;}}
        .profile-card{background:#fff;border:1px solid var(--sand);border-radius:var(--card-r);overflow:hidden;box-shadow:0 4px 24px rgba(15,14,13,.04);}
        .profile-card-header{padding:1.5rem 2rem;border-bottom:1px solid var(--cream);background:var(--paper);display:flex;align-items:center;gap:1rem;}
        .profile-card-icon{width:2.5rem;height:2.5rem;border-radius:.75rem;display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0;}
        .profile-card-title{font-family:'DM Serif Display',serif;font-size:1.05rem;color:var(--ink);}
        .profile-card-sub{font-size:.72rem;color:var(--muted);margin-top:.1rem;}
        .profile-card-body{padding:2rem;}
        .profile-card-footer{padding:1.25rem 2rem;border-top:1px solid var(--cream);background:var(--paper);display:flex;align-items:center;justify-content:flex-end;gap:1rem;}
        .field-group{margin-bottom:1.25rem;}
        .field-group:last-child{margin-bottom:0;}
        .field-label{display:block;font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:var(--muted);margin-bottom:.5rem;}
        .field-input{width:100%;padding:.85rem 1.1rem;background:var(--paper);border:1.5px solid var(--sand);border-radius:.85rem;font-size:.88rem;color:var(--ink);font-family:'DM Sans',sans-serif;outline:none;transition:var(--trans);}
        .field-input:focus{border-color:var(--accent);background:#fff;box-shadow:0 0 0 3px rgba(192,57,43,.08);}
        .field-input::placeholder{color:var(--muted);}
        .field-input.is-error{border-color:var(--accent);background:#fff9f9;}
        .field-input:disabled{opacity:.6;cursor:not-allowed;}
        .field-error{font-size:.72rem;color:var(--accent);margin-top:.4rem;display:flex;align-items:center;gap:.3rem;}
        .grid-2{display:grid;grid-template-columns:1fr 1fr;gap:1rem;}
        @media(max-width:480px){.grid-2{grid-template-columns:1fr;}}
        .btn-save{display:inline-flex;align-items:center;gap:.5rem;background:var(--ink);color:#fff;border:none;padding:.75rem 1.75rem;border-radius:.85rem;font-size:.72rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;cursor:pointer;transition:var(--trans);font-family:'DM Sans',sans-serif;}
        .btn-save:hover{background:var(--accent);transform:translateY(-1px);}
        .btn-cancel{display:inline-flex;align-items:center;gap:.4rem;background:transparent;color:var(--muted);border:1.5px solid var(--sand);padding:.7rem 1.4rem;border-radius:.85rem;font-size:.72rem;font-weight:700;letter-spacing:.08em;text-transform:uppercase;text-decoration:none;transition:var(--trans);cursor:pointer;font-family:'DM Sans',sans-serif;}
        .btn-cancel:hover{background:var(--cream);color:var(--ink);}
        .btn-danger{display:inline-flex;align-items:center;gap:.5rem;background:#fdecea;color:var(--accent);border:1px solid #f5c0bb;padding:.75rem 1.75rem;border-radius:.85rem;font-size:.72rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;cursor:pointer;transition:var(--trans);font-family:'DM Sans',sans-serif;}
        .btn-danger:hover{background:var(--accent);color:#fff;border-color:var(--accent);}
        .alert-success{background:#e6f5f2;color:var(--teal);border:1px solid #b8e0d9;border-radius:.75rem;padding:.75rem 1rem;font-size:.8rem;font-weight:500;display:flex;align-items:center;gap:.5rem;}
        .alert-error{background:#fdecea;color:var(--accent);border:1px solid #f5c0bb;border-radius:.75rem;padding:.75rem 1rem;font-size:.8rem;font-weight:500;margin-bottom:1.25rem;}

        /* MODAL */
        .modal-overlay{position:fixed;inset:0;background:rgba(15,14,13,.55);backdrop-filter:blur(4px);z-index:200;display:flex;align-items:center;justify-content:center;padding:1.5rem;opacity:0;pointer-events:none;transition:opacity .25s ease;}
        .modal-overlay.open{opacity:1;pointer-events:all;}
        .modal{background:var(--paper);border-radius:2rem;padding:2.5rem;max-width:420px;width:100%;position:relative;transform:translateY(20px) scale(.97);transition:transform .3s cubic-bezier(.34,1.56,.64,1);}
        .modal-overlay.open .modal{transform:translateY(0) scale(1);}
        .modal-icon{width:56px;height:56px;background:#fdecea;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.5rem;color:var(--accent);margin:0 auto 1.25rem;}
        .modal-title{font-family:'DM Serif Display',serif;font-size:1.3rem;color:var(--ink);text-align:center;margin-bottom:.5rem;}
        .modal-desc{font-size:.82rem;color:var(--muted);text-align:center;line-height:1.65;margin-bottom:1.5rem;}
        .modal-close{position:absolute;top:1rem;right:1rem;width:32px;height:32px;border-radius:50%;background:var(--cream);border:none;cursor:pointer;display:flex;align-items:center;justify-content:center;color:var(--muted);font-size:1rem;transition:var(--trans);}
        .modal-close:hover{background:var(--sand);color:var(--ink);}
        .modal-btns{display:flex;gap:.75rem;justify-content:flex-end;}
    </style>

    <div class="lib-page">
        <div class="max-w-7xl mx-auto px-6 lg:px-10">

            @if(session('status') === 'profile-updated')
            <div class="alert-success" style="margin-bottom:1.5rem;">
                <ion-icon name="checkmark-circle"></ion-icon> Profil berhasil diperbarui!
            </div>
            @endif

            <div class="section-rule"><span>informasi akun</span></div>

            <div class="profile-grid">

                {{-- ── UPDATE PROFILE ── --}}
                <div class="profile-card">
                    <div class="profile-card-header">
                        <div class="profile-card-icon" style="background:#e6f5f2;color:var(--teal);">
                            <ion-icon name="person"></ion-icon>
                        </div>
                        <div>
                            <p class="profile-card-title">Data Diri</p>
                            <p class="profile-card-sub">Perbarui informasi pribadi kamu</p>
                        </div>
                    </div>
                    <div class="profile-card-body">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>

                <div style="display:flex;flex-direction:column;gap:1.5rem;">
                    {{-- ── UPDATE PASSWORD ── --}}
                    <div class="profile-card">
                        <div class="profile-card-header">
                            <div class="profile-card-icon" style="background:#fdf6e3;color:var(--gold);">
                                <ion-icon name="lock-closed"></ion-icon>
                            </div>
                            <div>
                                <p class="profile-card-title">Ubah Password</p>
                                <p class="profile-card-sub">Gunakan password yang kuat</p>
                            </div>
                        </div>
                        <div class="profile-card-body">
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>

                    {{-- ── DELETE ACCOUNT ── --}}
                    <div class="profile-card">
                        <div class="profile-card-header">
                            <div class="profile-card-icon" style="background:#fdecea;color:var(--accent);">
                                <ion-icon name="trash"></ion-icon>
                            </div>
                            <div>
                                <p class="profile-card-title">Hapus Akun</p>
                                <p class="profile-card-sub">Tindakan ini tidak bisa dibatalkan</p>
                            </div>
                        </div>
                        <div class="profile-card-body">
                            @include('profile.partials.delete-user-form')
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @push('scripts')
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    @endpush
</x-app-layout>