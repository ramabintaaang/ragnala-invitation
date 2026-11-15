<div class="card profile-section-card">
    <div class="card-header profile-card-header">
        <div class="profile-card-header-title">
            <div class="profile-header-icon-box mint">
                <i data-lucide="user-pen"></i>
            </div>
            <div>
                <h3 class="profile-card-heading">Informasi Profil</h3>
                <p class="profile-card-subheading">Perbarui nama lengkap, email, dan kontak akun Anda.</p>
            </div>
        </div>
    </div>

    <div class="card-body profile-card-body">
        <form id="send-verification" method="post" action="{{ route('verification.send') }}">
            @csrf
        </form>

        <form method="post" action="{{ route('profile.update') }}" class="profile-form">
            @csrf
            @method('patch')

            {{-- Nama Lengkap --}}
            <div class="profile-form-group">
                <label for="name" class="profile-form-label">
                    Nama Lengkap <span class="required-star">*</span>
                </label>
                <div class="profile-input-wrapper">
                    <span class="profile-input-icon">
                        <i data-lucide="user"></i>
                    </span>
                    <input id="name"
                           name="name"
                           type="text"
                           class="profile-input {{ $errors->has('name') ? 'is-invalid' : '' }}"
                           value="{{ old('name', $user->name) }}"
                           required
                           autofocus
                           autocomplete="name"
                           placeholder="Contoh: Kaesang Pangarep">
                </div>
                @if ($errors->has('name'))
                    <p class="profile-field-error">
                        <i data-lucide="alert-circle"></i>
                        <span>{{ $errors->first('name') }}</span>
                    </p>
                @endif
            </div>

            {{-- Alamat Email --}}
            <div class="profile-form-group">
                <label for="email" class="profile-form-label">
                    Alamat Email <span class="required-star">*</span>
                </label>
                <div class="profile-input-wrapper">
                    <span class="profile-input-icon">
                        <i data-lucide="mail"></i>
                    </span>
                    <input id="email"
                           name="email"
                           type="email"
                           class="profile-input {{ $errors->has('email') ? 'is-invalid' : '' }}"
                           value="{{ old('email', $user->email) }}"
                           required
                           autocomplete="username"
                           placeholder="nama@email.com">
                </div>
                @if ($errors->has('email'))
                    <p class="profile-field-error">
                        <i data-lucide="alert-circle"></i>
                        <span>{{ $errors->first('email') }}</span>
                    </p>
                @endif

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="profile-unverified-notice">
                        <div class="notice-text">
                            <i data-lucide="alert-triangle"></i>
                            <span>Email Anda belum diverifikasi.</span>
                        </div>
                        <button form="send-verification" type="submit" class="btn-resend-verification">
                            Kirim Ulang Link Verifikasi
                        </button>
                    </div>

                    @if (session('status') === 'verification-link-sent')
                        <div class="profile-verification-success">
                            <i data-lucide="check-circle-2"></i>
                            <span>Link verifikasi baru telah dikirimkan ke alamat email Anda.</span>
                        </div>
                    @endif
                @endif
            </div>

            {{-- Nomor Telepon / WhatsApp --}}
            <div class="profile-form-group">
                <label for="phone_number" class="profile-form-label">
                    Nomor WhatsApp / Telepon
                </label>
                <div class="profile-input-wrapper">
                    <span class="profile-input-icon">
                        <i data-lucide="phone"></i>
                    </span>
                    <input id="phone_number"
                           name="phone_number"
                           type="text"
                           class="profile-input {{ $errors->has('phone_number') ? 'is-invalid' : '' }}"
                           value="{{ old('phone_number', $user->phone_number) }}"
                           autocomplete="tel"
                           placeholder="0812xxxxxxxx">
                </div>
                <span class="profile-field-hint">Digunakan untuk konfirmasi pesanan dan notifikasi sistem.</span>
                @if ($errors->has('phone_number'))
                    <p class="profile-field-error">
                        <i data-lucide="alert-circle"></i>
                        <span>{{ $errors->first('phone_number') }}</span>
                    </p>
                @endif
            </div>

            {{-- Role & Status (Info Readonly) --}}
            <div class="profile-form-group">
                <label class="profile-form-label">Peran & Status Akun</label>
                <div class="profile-badges-row">
                    <span class="profile-tag role">
                        <i data-lucide="{{ $user->role === 'admin' ? 'shield-check' : 'sparkles' }}"></i>
                        {{ $user->role === 'admin' ? 'Administrator Platform' : 'Pelanggan Terdaftar' }}
                    </span>
                    <span class="profile-tag status-{{ $user->status ?? 'active' }}">
                        <i data-lucide="check"></i>
                        {{ ($user->status ?? 'active') === 'active' ? 'Status: Aktif' : 'Status: Ditangguhkan' }}
                    </span>
                </div>
            </div>

            {{-- Actions --}}
            <div class="profile-form-actions">
                <button type="submit" class="btn-profile-primary">
                    <i data-lucide="save"></i>
                    <span>Simpan Perubahan</span>
                </button>

                @if (session('status') === 'profile-updated')
                    <div x-data="{ show: true }"
                         x-show="show"
                         x-transition
                         x-init="setTimeout(() => show = false, 3500)"
                         class="profile-action-feedback success">
                        <i data-lucide="check-circle-2"></i>
                        <span>Perubahan profil berhasil disimpan!</span>
                    </div>
                @endif
            </div>
        </form>
    </div>
</div>
