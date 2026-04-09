<form method="post" action="{{ route('password.update') }}">
    @csrf
    @method('put')

    <div class="field-group">
        <label for="current_password" class="field-label">Password Saat Ini</label>
        <input id="current_password" type="password" name="current_password"
            class="field-input {{ $errors->updatePassword->has('current_password') ? 'is-error' : '' }}"
            placeholder="Masukkan password saat ini"
            autocomplete="current-password">
        @if($errors->updatePassword->has('current_password'))
            <p class="field-error"><ion-icon name="alert-circle"></ion-icon> {{ $errors->updatePassword->first('current_password') }}</p>
        @endif
    </div>

    <div class="field-group">
        <label for="password" class="field-label">Password Baru</label>
        <input id="password" type="password" name="password"
            class="field-input {{ $errors->updatePassword->has('password') ? 'is-error' : '' }}"
            placeholder="Masukkan password baru"
            autocomplete="new-password">
        @if($errors->updatePassword->has('password'))
            <p class="field-error"><ion-icon name="alert-circle"></ion-icon> {{ $errors->updatePassword->first('password') }}</p>
        @endif
    </div>

    <div class="field-group">
        <label for="password_confirmation" class="field-label">Konfirmasi Password Baru</label>
        <input id="password_confirmation" type="password" name="password_confirmation"
            class="field-input {{ $errors->updatePassword->has('password_confirmation') ? 'is-error' : '' }}"
            placeholder="Ulangi password baru"
            autocomplete="new-password">
        @if($errors->updatePassword->has('password_confirmation'))
            <p class="field-error"><ion-icon name="alert-circle"></ion-icon> {{ $errors->updatePassword->first('password_confirmation') }}</p>
        @endif
    </div>

    <div style="display:flex;align-items:center;gap:1rem;margin-top:1.5rem;">
        <button type="submit" class="btn-save">
            <ion-icon name="lock-closed"></ion-icon> Ubah Password
        </button>
        @if(session('status') === 'password-updated')
            <span style="font-size:.78rem;color:var(--teal);font-weight:600;display:flex;align-items:center;gap:.3rem;">
                <ion-icon name="checkmark-circle"></ion-icon> Password diperbarui!
            </span>
        @endif
    </div>
</form>