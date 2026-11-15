<div class="card profile-section-card">
    <div class="card-header profile-card-header">
        <div class="profile-card-header-title">
            <div class="profile-header-icon-box peach">
                <i data-lucide="shield-check"></i>
            </div>
            <div>
                <h3 class="profile-card-heading">Keamanan & Password</h3>
                <p class="profile-card-subheading">Pastikan akun Anda menggunakan kata sandi yang kuat dan aman.</p>
            </div>
        </div>
    </div>

    <div class="card-body profile-card-body">
        <form method="post" action="{{ route('password.update') }}" class="profile-form">
            @csrf
            @method('put')

            {{-- Password Saat Ini --}}
            <div class="profile-form-group">
                <label for="update_password_current_password" class="profile-form-label">
                    Password Saat Ini <span class="required-star">*</span>
                </label>
                <div class="profile-input-wrapper">
                    <span class="profile-input-icon">
                        <i data-lucide="lock"></i>
                    </span>
                    <input id="update_password_current_password"
                           name="current_password"
                           type="password"
                           class="profile-input {{ $errors->updatePassword->has('current_password') ? 'is-invalid' : '' }}"
                           autocomplete="current-password"
                           placeholder="••••••••">
                </div>
                @if ($errors->updatePassword->has('current_password'))
                    <p class="profile-field-error">
                        <i data-lucide="alert-circle"></i>
                        <span>{{ $errors->updatePassword->first('current_password') }}</span>
                    </p>
                @endif
            </div>

            {{-- Password Baru --}}
            <div class="profile-form-group">
                <label for="update_password_password" class="profile-form-label">
                    Password Baru <span class="required-star">*</span>
                </label>
                <div class="profile-input-wrapper">
                    <span class="profile-input-icon">
                        <i data-lucide="key-round"></i>
                    </span>
                    <input id="update_password_password"
                           name="password"
                           type="password"
                           class="profile-input {{ $errors->updatePassword->has('password') ? 'is-invalid' : '' }}"
                           autocomplete="new-password"
                           placeholder="Minimal 8 karakter">
                </div>
                <span class="profile-field-hint">Gunakan kombinasi minimal 8 karakter dengan huruf, angka, dan simbol.</span>
                @if ($errors->updatePassword->has('password'))
                    <p class="profile-field-error">
                        <i data-lucide="alert-circle"></i>
                        <span>{{ $errors->updatePassword->first('password') }}</span>
                    </p>
                @endif
            </div>

            {{-- Konfirmasi Password Baru --}}
            <div class="profile-form-group">
                <label for="update_password_password_confirmation" class="profile-form-label">
                    Konfirmasi Password Baru <span class="required-star">*</span>
                </label>
                <div class="profile-input-wrapper">
                    <span class="profile-input-icon">
                        <i data-lucide="check-check"></i>
                    </span>
                    <input id="update_password_password_confirmation"
                           name="password_confirmation"
                           type="password"
                           class="profile-input {{ $errors->updatePassword->has('password_confirmation') ? 'is-invalid' : '' }}"
                           autocomplete="new-password"
                           placeholder="Ulangi password baru">
                </div>
                @if ($errors->updatePassword->has('password_confirmation'))
                    <p class="profile-field-error">
                        <i data-lucide="alert-circle"></i>
                        <span>{{ $errors->updatePassword->first('password_confirmation') }}</span>
                    </p>
                @endif
            </div>

            {{-- Actions --}}
            <div class="profile-form-actions">
                <button type="submit" class="btn-profile-primary">
                    <i data-lucide="refresh-cw"></i>
                    <span>Perbarui Password</span>
                </button>

                @if (session('status') === 'password-updated')
                    <div x-data="{ show: true }"
                         x-show="show"
                         x-transition
                         x-init="setTimeout(() => show = false, 3500)"
                         class="profile-action-feedback success">
                        <i data-lucide="check-circle-2"></i>
                        <span>Password berhasil diperbarui!</span>
                    </div>
                @endif
            </div>
        </form>
    </div>
</div>
