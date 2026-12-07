<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle ?? 'Invitation by Ragnala — Setiap Kabar Bahagia Layak Dirayakan dengan Meriah' }}</title>
    <meta name="description" content="Kreasikan undangan digital pernikahan elegan dengan model one-time purchase, multi-template eksklusif, RSVP interaktif, dan kado digital.">

    <link rel="icon" href="/favicon.ico" sizes="48x48">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">
    <link rel="manifest" href="/site.webmanifest">
    <meta name="theme-color" content="#FAEDE8">

    {{-- Google Fonts: Outfit & Cormorant Garamond --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/landing.jsx'])
</head>
<body class="bg-[#FAEDE8] text-[#3F3F46] font-sans antialiased selection:bg-[#FDECE7] selection:text-[#059669] min-h-screen">
    <script id="landing-bootstrap-data" type="application/json">@json($landingPayload ?? ['templates' => [], 'categories' => [], 'settings' => []])</script>
    <div id="landing-root"
         data-auth="{{ auth()->check() ? 'true' : 'false' }}"
         data-user-name="{{ auth()->user()?->name ?? '' }}"
         data-user-role="{{ auth()->user()?->role ?? '' }}"
         data-path="{{ '/' . request()->path() }}"></div>
</body>
</html>
