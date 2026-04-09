<form method="post" action="{{ route('profile.update') }}">
    @csrf
    @method('patch')

    {{-- Nama Lengkap --}}
    <div class="field-group">
        <label for="nama_lengkap" class="field-label">Nama Lengkap</label>
        <input id="nama_lengkap" type="text" name="nama_lengkap"
            value="{{ old('nama_lengkap', $user->nama_lengkap) }}"
            class="field-input {{ $errors->has('nama_lengkap') ? 'is-error' : '' }}"
            placeholder="Nama lengkap kamu" required autofocus>
        @if($errors->has('nama_lengkap'))
            <p class="field-error"><ion-icon name="alert-circle"></ion-icon> {{ $errors->first('nama_lengkap') }}</p>
        @endif
    </div>

    {{-- Username --}}
    <div class="field-group">
        <label for="username" class="field-label">Username</label>
        <input id="username" type="text" name="username"
            value="{{ old('username', $user->username) }}"
            class="field-input {{ $errors->has('username') ? 'is-error' : '' }}"
            placeholder="Username kamu" required>
        @if($errors->has('username'))
            <p class="field-error"><ion-icon name="alert-circle"></ion-icon> {{ $errors->first('username') }}</p>
        @endif
    </div>

    {{-- NIS & Kelas --}}
    <div class="grid-2">
        <div class="field-group">
            <label for="nis" class="field-label">NIS</label>
            <input id="nis" type="text" name="nis"
                value="{{ old('nis', $user->nis) }}"
                class="field-input {{ $errors->has('nis') ? 'is-error' : '' }}"
                placeholder="Nomor Induk Siswa">
            @if($errors->has('nis'))
                <p class="field-error"><ion-icon name="alert-circle"></ion-icon> {{ $errors->first('nis') }}</p>
            @endif
        </div>
        <div class="field-group">
            <label for="kelas" class="field-label">Kelas</label>
            <input id="kelas" type="text" name="kelas"
                value="{{ old('kelas', $user->kelas) }}"
                class="field-input {{ $errors->has('kelas') ? 'is-error' : '' }}"
                placeholder="Contoh: XII IPA 1">
            @if($errors->has('kelas'))
                <p class="field-error"><ion-icon name="alert-circle"></ion-icon> {{ $errors->first('kelas') }}</p>
            @endif
        </div>
    </div>

    {{-- Alamat --}}
    <div class="field-group">
        <label for="alamat" class="field-label">Alamat</label>
        <textarea id="alamat" name="alamat" rows="3"
            class="field-input {{ $errors->has('alamat') ? 'is-error' : '' }}"
            placeholder="Alamat lengkap kamu"
            style="resize:vertical;">{{ old('alamat', $user->alamat) }}</textarea>
        @if($errors->has('alamat'))
            <p class="field-error"><ion-icon name="alert-circle"></ion-icon> {{ $errors->first('alamat') }}</p>
        @endif
    </div>

    <div style="display:flex;align-items:center;gap:1rem;margin-top:1.5rem;">
        <button type="submit" class="btn-save">
            <ion-icon name="checkmark-circle"></ion-icon> Simpan Perubahan
        </button>
        @if(session('status') === 'profile-updated')
            <span style="font-size:.78rem;color:var(--teal);font-weight:600;display:flex;align-items:center;gap:.3rem;">
                <ion-icon name="checkmark-circle"></ion-icon> Tersimpan!
            </span>
        @endif
    </div>
</form>