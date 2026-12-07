<x-guest-layout :wide="false" :title="'Portal Pengantin — ' . $invitation->title">
    <div class="p-6 sm:p-8 bg-white">
        {{-- Brand Header --}}
        <div class="flex items-center justify-between gap-3 mb-6">
            <a href="/" class="inline-flex items-center gap-2.5 rounded-xl focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#059669]">
                <div class="w-9 h-9 rounded-xl bg-gradient-to-tr from-[#9E691A] via-[#DFAC42] to-[#FFF5C2] p-[1.5px] shadow-sm flex-shrink-0">
                    <div class="w-full h-full bg-white rounded-[10px] flex items-center justify-center p-1.5">
                        <img src="/images/branding/ragnala-symbol-gold.svg" alt="Invitation by Ragnala" class="w-full h-full object-contain">
                    </div>
                </div>
                <div>
                    <div class="text-sm font-extrabold text-[#18181B] tracking-tight leading-none">
                        Invitation <span class="text-[#F87171]">by Ragnala</span>
                    </div>
                    <div class="text-[0.68rem] font-medium text-[#71717A] mt-0.5">Portal Pengantin Terima Jadi</div>
                </div>
            </a>

            <a href="{{ route('invitation.public', $invitation->slug) }}" target="_blank" rel="noopener noreferrer"
               class="inline-flex items-center gap-1.5 text-xs font-semibold text-[#065F46] bg-[#E1F8F0] hover:bg-[#D1FAE5] px-3 py-1.5 rounded-full transition-colors">
                <span>Lihat Undangan</span>
            </a>
        </div>

        <div class="mb-5">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FEF2F2] text-[#991B1B] text-[0.7rem] font-bold tracking-wide uppercase mb-2.5">
                <span class="w-1.5 h-1.5 rounded-full bg-[#F87171]"></span>
                Portal Terlindungi PIN
            </span>
            <h1 class="text-xl sm:text-2xl font-black text-[#18181B] tracking-tight leading-snug">
                {{ $invitation->title }}
            </h1>
            <p class="text-xs sm:text-sm text-[#71717A] mt-1 leading-relaxed">
                @if($disabled)
                    Portal PIN untuk undangan ini saat ini belum diaktifkan oleh Admin. Silakan hubungi tim Invitation by Ragnala untuk mendapatkan PIN akses.
                @else
                    Masukkan PIN Akses yang diberikan Admin untuk menambah daftar tamu, kirim undangan via WhatsApp, serta memantau RSVP &amp; ucapan.
                @endif
            </p>
        </div>

        @if (session('status'))
            <div class="mb-4 rounded-2xl border border-[#A7F3D0] bg-[#E1F8F0] px-4 py-3 text-xs sm:text-sm font-medium text-[#065F46]" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->has('pin'))
            <div class="mb-4 rounded-2xl border border-[#FECACA] bg-[#FEF2F2] px-4 py-3 text-xs sm:text-sm font-medium text-[#991B1B]" role="alert">
                {{ $errors->first('pin') }}
            </div>
        @endif

        @if(!$disabled)
            <form method="POST" action="{{ route('portal.unlock', $invitation->slug) }}" class="space-y-4">
                @csrf

                <div>
                    <label for="pin" class="block text-xs font-bold text-[#3F3F46] mb-1.5">
                        PIN Akses Pengantin (4–8 Digit)
                    </label>
                    <input id="pin"
                           name="pin"
                           type="password"
                           inputmode="numeric"
                           autocomplete="one-time-code"
                           minlength="4"
                           maxlength="12"
                           required
                           autofocus
                           placeholder="••••••"
                           class="w-full px-4 py-3.5 text-center text-xl font-black tracking-[0.4em] rounded-2xl border border-[#E4E4E7] bg-[#FAF8F7] text-[#18181B] focus:outline-none focus:ring-2 focus:ring-[#059669] focus:border-[#059669] focus:bg-white transition-all">
                </div>

                <button type="submit"
                        class="w-full py-3.5 px-5 rounded-2xl bg-[#059669] hover:bg-[#047857] text-white font-bold text-sm shadow-sm transition-colors cursor-pointer">
                    Buka Portal Pengantin
                </button>
            </form>
        @endif

        <div class="mt-6 pt-4 border-t border-[#F4F4F5] flex items-center justify-between text-xs text-[#71717A]">
            <span>Slug: <code class="font-mono text-[#18181B]">/u/{{ $invitation->slug }}</code></span>
            <a href="{{ route('login') }}" class="font-semibold text-[#059669] hover:underline">
                Sudah punya akun? Masuk
            </a>
        </div>
    </div>
</x-guest-layout>

