<div class="card profile-danger-card" x-data="{ showModal: {{ $errors->userDeletion->isNotEmpty() ? 'true' : 'false' }} }">
    <div class="card-body profile-danger-body">
        <div class="profile-danger-content">
            <div class="profile-danger-icon-box">
                <i data-lucide="alert-triangle"></i>
            </div>
            <div class="profile-danger-info">
                <h3 class="profile-danger-title">Zona Bahaya: Hapus Akun</h3>
                <p class="profile-danger-desc">
                    Setelah akun Anda dihapus, semua data profil, undangan pernikahan yang telah dibuat, dan saldo dompet akan dihapus secara permanen. Tindakan ini tidak dapat dibatalkan.
                </p>
            </div>
        </div>

        <div class="profile-danger-action">
            <button type="button"
                    class="btn-danger-outline"
                    @click="showModal = true">
                <i data-lucide="trash-2"></i>
                <span>Hapus Akun Saya</span>
            </button>
        </div>
    </div>

    {{-- Confirmation Modal (Alpine.js) --}}
    <div class="profile-modal-backdrop"
         x-show="showModal"
         x-transition.opacity
         style="display: none;"
         @keydown.escape.window="showModal = false">
        <div class="profile-modal-box"
             @click.away="showModal = false"
             x-show="showModal"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 transform scale-95"
             x-transition:enter-end="opacity-100 transform scale-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 transform scale-100"
             x-transition:leave-end="opacity-0 transform scale-95">

            <div class="profile-modal-header">
                <div class="profile-modal-icon-danger">
                    <i data-lucide="alert-octagon"></i>
                </div>
                <div>
                    <h4 class="profile-modal-title">Konfirmasi Hapus Akun</h4>
                    <p class="profile-modal-subtitle">Apakah Anda benar-benar yakin ingin menghapus akun Anda?</p>
                </div>
                <button type="button" class="profile-modal-close" @click="showModal = false" aria-label="Tutup">
                    <i data-lucide="x"></i>
                </button>
            </div>

            <div class="profile-modal-content">
                <p class="profile-modal-warning-text">
                    Semua riwayat transaksi, katalog undangan yang sedang aktif, dan data profil akan dihapus secara permanen dari server Invitation by Ragnala. Masukkan kata sandi akun Anda untuk mengonfirmasi.
                </p>

                <form method="post" action="{{ route('profile.destroy') }}" id="delete-user-form">
                    @csrf
                    @method('delete')

                    <div class="profile-form-group" style="margin-top: 16px;">
                        <label for="delete_password" class="profile-form-label">
                            Konfirmasi Password Anda <span class="required-star">*</span>
                        </label>
                        <div class="profile-input-wrapper">
                            <span class="profile-input-icon">
                                <i data-lucide="lock"></i>
                            </span>
                            <input id="delete_password"
                                   name="password"
                                   type="password"
                                   class="profile-input {{ $errors->userDeletion->has('password') ? 'is-invalid' : '' }}"
                                   placeholder="Masukkan password Anda untuk konfirmasi"
                                   required>
                        </div>
                        @if ($errors->userDeletion->has('password'))
                            <p class="profile-field-error">
                                <i data-lucide="alert-circle"></i>
                                <span>{{ $errors->userDeletion->first('password') }}</span>
                            </p>
                        @endif
                    </div>
                </form>
            </div>

            <div class="profile-modal-footer">
                <button type="button" class="btn-modal-cancel" @click="showModal = false">
                    Batalkan
                </button>
                <button type="submit" form="delete-user-form" class="btn-modal-delete">
                    <i data-lucide="trash-2"></i>
                    <span>Ya, Hapus Akun Permanen</span>
                </button>
            </div>
        </div>
    </div>
</div>
