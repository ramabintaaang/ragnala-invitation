<x-guest-layout :wide="true" title="Masuk ke Dashboard — Invitation by Ragnala">
    <div class="grid grid-cols-1 lg:grid-cols-12">

        {{-- ── KOLOM KIRI: FORM MASUK ─────────────────────────────────── --}}
        <div class="lg:col-span-6 p-6 sm:p-10 lg:p-12 flex flex-col justify-between bg-white">
            <div>
                {{-- Top Brand Bar --}}
                <div class="flex items-center justify-between gap-4 mb-8">
                    <a href="/" class="inline-flex items-center gap-2.5 group focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#059669] rounded-xl">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-[#9E691A] via-[#DFAC42] to-[#FFF5C2] p-[1.5px] shadow-sm flex-shrink-0">
                            <div class="w-full h-full bg-white rounded-[10px] flex items-center justify-center p-1.5">
                                <img src="/images/branding/ragnala-symbol-gold.svg" alt="Invitation by Ragnala" class="w-full h-full object-contain">
                            </div>
                        </div>
                        <div>
                            <div class="text-sm font-extrabold text-[#18181B] tracking-tight leading-none">
                                Invitation <span class="text-[#F87171]">by Ragnala</span>
                            </div>
                            <div class="text-[0.68rem] font-medium text-[#71717A] mt-0.5">Dashboard Pengantin</div>
                        </div>
                    </a>

                    <a href="/" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#71717A] hover:text-[#18181B] bg-[#FAF8F7] hover:bg-[#F3ECE9] border border-[#F0EBE8] px-3 py-2 rounded-full transition-colors">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5"/><path d="m12 19-7-7 7-7"/></svg>
                        <span>Beranda</span>
                    </a>
                </div>

                {{-- Heading --}}
                <div class="mb-6">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#E1F8F0] text-[#065F46] text-[0.7rem] font-bold tracking-wide uppercase mb-3">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#059669]"></span>
                        Akses Dashboard 365 Hari
                    </span>
                    <h1 id="login-title" class="text-2xl sm:text-3xl font-black text-[#18181B] tracking-tight leading-tight">
                        Selamat Datang Kembali
                    </h1>
                    <p class="text-sm text-[#71717A] mt-1.5 leading-relaxed">
                        Masuk untuk mengelola undangan, buku tamu WhatsApp, doa restu, dan saldo dompet Anda.
                    </p>
                </div>

                {{-- Session Status --}}
                @if (session('status'))
                    <div class="mb-5 rounded-2xl border border-[#A7F3D0] bg-[#E1F8F0] px-4 py-3 text-xs sm:text-sm font-medium text-[#065F46]" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- Login Form --}}
                <form method="POST" action="{{ route('login') }}" id="loginForm" aria-labelledby="login-title" class="space-y-5">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-xs sm:text-sm font-bold text-[#18181B] mb-1.5">
                            Alamat Email
                        </label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            spellcheck="false"
                            autocorrect="off"
                            autocapitalize="none"
                            enterkeyhint="next"
                            placeholder="nama@email.com"
                            @if($errors->has('email')) aria-invalid="true" aria-describedby="email-error" @endif
                            class="w-full min-h-[48px] px-4 py-3 text-base sm:text-sm rounded-xl border border-[#EBDCD5] bg-[#FAF8F7] text-[#18181B] placeholder:text-[#A1A1AA] focus:bg-white focus:border-[#059669] focus:outline-none focus:ring-2 focus:ring-[#059669]/20 transition-all"
                        >
                        @if($errors->has('email'))
                            <p id="email-error" class="mt-1.5 text-xs font-semibold text-[#991B1B]" role="alert">
                                {{ $errors->first('email') }}
                            </p>
                        @endif
                    </div>

                    {{-- Password --}}
                    <div>
                        <div class="flex items-center justify-between mb-1.5">
                            <label for="password" class="block text-xs sm:text-sm font-bold text-[#18181B]">
                                Password
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs font-semibold text-[#059669] hover:text-[#065F46] hover:underline focus-visible:outline-2 focus-visible:outline-[#059669] rounded">
                                    Lupa password?
                                </a>
                            @endif
                        </div>

                        <div class="relative">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                required
                                autocomplete="current-password"
                                enterkeyhint="done"
                                placeholder="Masukkan password Anda"
                                @if($errors->has('password')) aria-invalid="true" aria-describedby="password-error" @endif
                                class="w-full min-h-[48px] pl-4 pr-12 py-3 text-base sm:text-sm rounded-xl border border-[#EBDCD5] bg-[#FAF8F7] text-[#18181B] placeholder:text-[#A1A1AA] focus:bg-white focus:border-[#059669] focus:outline-none focus:ring-2 focus:ring-[#059669]/20 transition-all"
                            >
                            <button
                                type="button"
                                id="togglePasswordBtn"
                                aria-pressed="false"
                                aria-label="Tampilkan password"
                                class="absolute inset-y-0 right-0 px-3.5 inline-flex items-center justify-center text-[#71717A] hover:text-[#18181B] focus-visible:outline-2 focus-visible:outline-[#059669] rounded-r-xl cursor-pointer"
                            >
                                <svg id="iconEyeOpen" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                <svg id="iconEyeClosed" class="hidden" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
                                    <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c7 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
                                    <path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
                                    <line x1="2" x2="22" y1="2" y2="22"/>
                                </svg>
                            </button>
                        </div>
                        @if($errors->has('password'))
                            <p id="password-error" class="mt-1.5 text-xs font-semibold text-[#991B1B]" role="alert">
                                {{ $errors->first('password') }}
                            </p>
                        @endif
                    </div>

                    {{-- Remember Me --}}
                    <div class="flex items-center justify-between pt-0.5">
                        <label for="remember_me" class="inline-flex items-center gap-2.5 cursor-pointer select-none py-1">
                            <input
                                id="remember_me"
                                name="remember"
                                type="checkbox"
                                class="w-4 h-4 rounded border-[#D4C5BD] text-[#059669] accent-[#059669] focus:ring-[#059669]"
                            >
                            <span class="text-xs sm:text-sm text-[#52525B] font-medium">Ingat saya di perangkat ini</span>
                        </label>
                    </div>

                    {{-- Primary Submit Button --}}
                    <button
                        type="submit"
                        id="loginSubmitBtn"
                        class="w-full min-h-[48px] inline-flex items-center justify-center gap-2 rounded-full bg-[#059669] hover:bg-[#065F46] active:scale-[0.99] text-white text-sm font-bold px-6 py-3.5 shadow-[0_6px_20px_rgba(5,150,105,0.3)] hover:shadow-[0_8px_24px_rgba(5,150,105,0.38)] transition-all cursor-pointer focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#059669]"
                    >
                        <span>Masuk ke Dashboard</span>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </button>
                </form>
            </div>

            {{-- Footer Register Link --}}
            <div class="mt-8 pt-6 border-t border-[#F0EBE8] flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs sm:text-sm text-[#71717A]">
                <span>Belum punya akun Ragnala?</span>
                <a href="{{ route('register') }}" class="inline-flex items-center gap-1 font-bold text-[#059669] hover:text-[#065F46] hover:underline">
                    <span>Daftar Gratis Sekarang</span>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
                </a>
            </div>
        </div>

        {{-- ── KOLOM KANAN: SHOWCASE BRANDING EDITORIAL ───────────────── --}}
        <div class="hidden lg:flex lg:col-span-6 relative bg-[#FAF8F7] border-l border-[#F0EBE8] p-10 xl:p-12 flex-col justify-between overflow-hidden">
            {{-- Soft Ambient Gradient --}}
            <div class="pointer-events-none absolute -top-16 -right-16 w-72 h-72 rounded-full bg-[#E1F8F0]/80 blur-2xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute -bottom-16 -left-16 w-72 h-72 rounded-full bg-[#FDECE7]/90 blur-2xl" aria-hidden="true"></div>

            <div class="relative z-10">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#FEF2EE] border border-[#FDECE7] text-[#991B1B] text-[0.7rem] font-bold tracking-wide mb-5">
                    <span class="w-2 h-2 rounded-full bg-[#F87171]"></span>
                    <span>RAGNALA SUITE 2.0</span>
                </div>

                <h2 class="text-3xl font-black text-[#18181B] tracking-tight leading-snug mb-3">
                    Setiap Kabar Bahagia Layak
                    <span class="font-editorial italic font-bold text-[#059669]">Dirayakan dengan Meriah.</span>
                </h2>
                <p class="text-sm text-[#71717A] leading-relaxed">
                    Kelola seluruh undangan pernikahan digital Anda dalam satu tempat — sekali bayar untuk masa aktif 365 hari tanpa biaya langganan bulanan.
                </p>
            </div>

            {{-- Editorial Preview Card (matching Dashboard & Landing) --}}
            <div class="relative z-10 my-7 bg-white rounded-3xl border border-[#EBDCD5] shadow-[0_14px_38px_rgba(24,24,27,0.06)] p-4">
                <div class="relative rounded-2xl overflow-hidden h-44 mb-4">
                    <img src="/templates/asmaraloka/prewedding-desktop.jpg" alt="Pratinjau Template Asmaraloka" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#18181B]/75 via-[#18181B]/20 to-transparent"></div>
                    <div class="absolute bottom-3 left-4 right-4 flex items-end justify-between text-white">
                        <div>
                            <div class="text-[0.62rem] uppercase tracking-[0.16em] text-[#FDE68A] font-bold">Koleksi Eksklusif</div>
                            <div class="font-editorial text-xl font-bold leading-tight">Kaesang &amp; Erina</div>
                        </div>
                        <a href="/demo/asmaraloka?to=Bpk.+Budi+Santoso" class="text-[0.7rem] font-bold bg-white/95 text-[#18181B] hover:bg-white px-3 py-1.5 rounded-full shadow-sm transition-colors">
                            Lihat Demo ↗
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2.5 text-xs">
                    <div class="p-2.5 rounded-xl bg-[#FAF8F7] border border-[#F0EBE8]">
                        <div class="font-bold text-[#18181B]">Wedding Photobooth</div>
                        <div class="text-[0.68rem] text-[#71717A] mt-0.5">5 Filter &amp; Photostrip 3-Pose</div>
                    </div>
                    <div class="p-2.5 rounded-xl bg-[#FAF8F7] border border-[#F0EBE8]">
                        <div class="font-bold text-[#18181B]">Studio Kreasi Live</div>
                        <div class="text-[0.68rem] text-[#71717A] mt-0.5">Preview Instan di Browser</div>
                    </div>
                    <div class="p-2.5 rounded-xl bg-[#FAF8F7] border border-[#F0EBE8]">
                        <div class="font-bold text-[#18181B]">Buku Tamu WhatsApp</div>
                        <div class="text-[0.68rem] text-[#71717A] mt-0.5">Link Personal Unlimited</div>
                    </div>
                    <div class="p-2.5 rounded-xl bg-[#FAF8F7] border border-[#F0EBE8]">
                        <div class="font-bold text-[#18181B]">Amplop QRIS &amp; Bank</div>
                        <div class="text-[0.68rem] text-[#71717A] mt-0.5">0% Potongan Transaksi</div>
                    </div>
                </div>
            </div>

            {{-- Trust Footer --}}
            <div class="relative z-10 flex items-center justify-between text-xs text-[#71717A]">
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-[#E1F8F0] text-[#059669] font-bold text-[0.68rem]">✓</span>
                    <span>Bebas iklan &amp; aktif 1 tahun penuh</span>
                </div>
                <span class="font-semibold text-[#18181B]">invitation.ragnala.com</span>
            </div>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const passwordInput = document.getElementById('password');
            const toggleBtn = document.getElementById('togglePasswordBtn');
            const eyeOpen = document.getElementById('iconEyeOpen');
            const eyeClosed = document.getElementById('iconEyeClosed');
            const loginForm = document.getElementById('loginForm');
            const submitBtn = document.getElementById('loginSubmitBtn');

            if (toggleBtn && passwordInput) {
                toggleBtn.addEventListener('click', () => {
                    const isHidden = passwordInput.type === 'password';
                    passwordInput.type = isHidden ? 'text' : 'password';
                    toggleBtn.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
                    toggleBtn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
                    if (eyeOpen && eyeClosed) {
                        eyeOpen.classList.toggle('hidden', isHidden);
                        eyeClosed.classList.toggle('hidden', !isHidden);
                    }
                });
            }

            if (loginForm && submitBtn) {
                loginForm.addEventListener('submit', () => {
                    submitBtn.disabled = true;
                    submitBtn.classList.add('opacity-75', 'cursor-not-allowed');
                });
            }
        });
    </script>
</x-guest-layout>
