@props([
    'wide' => false,
    'title' => null,
])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#FAEDE8">

        <title>{{ $title ?? (config('app.name', 'Invitation by Ragnala') . ' — Masuk & Kelola Undangan') }}</title>

        <link rel="icon" href="/favicon.ico" sizes="48x48">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        {{-- Google Fonts: Outfit & Cormorant Garamond (matching Landing & Dashboard) --}}
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,400;1,600&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            :root {
                --ragnala-bg-outer: #FAEDE8;
                --ragnala-bg-card: #FFFFFF;
                --ragnala-bg-subtle: #FAF8F7;
                --ragnala-mint-deep: #059669;
                --ragnala-mint-dark: #065F46;
                --ragnala-mint-soft: #E1F8F0;
                --ragnala-coral: #F87171;
                --ragnala-peach-soft: #FEF2EE;
                --ragnala-peach-light: #FDECE7;
                --ragnala-text-heading: #18181B;
                --ragnala-text-body: #3F3F46;
                --ragnala-text-muted: #71717A;
                --ragnala-border: #F0EBE8;
                --ragnala-border-input: #EBDCD5;
            }
            body {
                font-family: 'Outfit', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
                background-color: var(--ragnala-bg-outer);
                color: var(--ragnala-text-body);
            }
            .font-editorial {
                font-family: 'Cormorant Garamond', Georgia, serif;
            }
        </style>
    </head>
    <body class="antialiased selection:bg-[#FDECE7] selection:text-[#059669]">
        <div class="relative min-h-screen flex flex-col justify-center items-center px-4 py-6 sm:px-6 sm:py-10 overflow-hidden">
            {{-- Ambient Soft Radial Glow (matching Landing Page) --}}
            <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden" aria-hidden="true">
                <div class="absolute -top-24 -left-24 w-[440px] h-[440px] rounded-full bg-[#E1F8F0]/65 blur-3xl"></div>
                <div class="absolute -bottom-24 -right-24 w-[480px] h-[480px] rounded-full bg-[#FDECE7]/85 blur-3xl"></div>
            </div>

            @if($wide)
                <div class="w-full max-w-[1040px] bg-white rounded-[28px] sm:rounded-[32px] border border-[#F0EBE8] shadow-[0_24px_70px_rgba(220,140,130,0.16),0_4px_20px_rgba(0,0,0,0.03)] overflow-hidden">
                    {{ $slot }}
                </div>
            @else
                <div class="mb-5">
                    <a href="/" class="inline-flex items-center gap-3 group">
                        <div class="w-11 h-11 rounded-2xl bg-white border border-[#EBDCD5] shadow-sm flex items-center justify-center p-2 transition-transform group-hover:scale-105">
                            <img src="/images/branding/ragnala-symbol-gold.svg" alt="Logo Invitation by Ragnala" class="w-full h-full object-contain">
                        </div>
                        <div class="text-left">
                            <div class="text-base font-extrabold text-[#18181B] leading-tight">Invitation by Ragnala</div>
                            <div class="text-[0.72rem] font-medium text-[#71717A]">Undangan Digital Eksklusif</div>
                        </div>
                    </a>
                </div>

                <div class="w-full sm:max-w-md px-6 py-7 sm:px-8 sm:py-8 bg-white border border-[#F0EBE8] shadow-[0_24px_70px_rgba(220,140,130,0.15),0_4px_20px_rgba(0,0,0,0.03)] overflow-hidden rounded-[28px]">
                    {{ $slot }}
                </div>
            @endif
        </div>
    </body>
</html>
