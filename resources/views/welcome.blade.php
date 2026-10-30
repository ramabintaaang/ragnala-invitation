<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Berkah Bahagia — Platform Undangan Pernikahan Digital Multi-Template</title>
    <meta name="description" content="Kreasikan undangan digital pernikahan elegan dengan model one-time purchase, multi-template eksklusif, RSVP interaktif, dan kado digital.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,600;0,700;1,400&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>

    <style>
        :root {
            --bg-dark: #09090b;
            --bg-card: rgba(24, 24, 27, 0.7);
            --border: rgba(255, 255, 255, 0.08);
            --gold-1: #d4af37;
            --gold-2: #f59e0b;
            --gold-light: #fef3c7;
            --text-1: #fafafa;
            --text-2: #a1a1aa;
            --text-3: #71717a;
        }

        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            background-color: var(--bg-dark);
            color: var(--text-1);
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* Ambient Glow */
        .ambient-glow {
            position: fixed;
            top: -20%;
            left: 50%;
            transform: translateX(-50%);
            width: 800px;
            height: 600px;
            background: radial-gradient(circle, rgba(212, 175, 55, 0.12) 0%, rgba(0,0,0,0) 70%);
            pointer-events: none;
            z-index: 0;
        }

        nav {
            position: sticky;
            top: 0;
            z-index: 50;
            backdrop-filter: blur(16px);
            background: rgba(9, 9, 11, 0.8);
            border-bottom: 1px solid var(--border);
            padding: 16px 24px;
        }
        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .brand-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--gold-2), var(--gold-1));
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1a0f00;
        }
        .brand-name {
            font-family: 'Cormorant Garamond', serif;
            font-size: 1.45rem;
            font-weight: 700;
            color: var(--text-1);
            letter-spacing: -0.01em;
        }
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 9999px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .btn-ghost {
            color: var(--text-2);
            border: 1px solid var(--border);
            background: rgba(255,255,255,0.03);
        }
        .btn-ghost:hover {
            color: var(--text-1);
            border-color: rgba(255,255,255,0.2);
            background: rgba(255,255,255,0.06);
        }
        .btn-gold {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #000;
            font-weight: 700;
            box-shadow: 0 4px 20px rgba(245, 158, 11, 0.25);
        }
        .btn-gold:hover {
            background: linear-gradient(135deg, #fbbf24, #f59e0b);
            transform: translateY(-1px);
            box-shadow: 0 6px 24px rgba(245, 158, 11, 0.35);
        }

        /* Hero Section */
        .hero {
            position: relative;
            z-index: 1;
            padding: 90px 24px 60px;
            text-align: center;
            max-width: 900px;
            margin: 0 auto;
        }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            border-radius: 9999px;
            background: rgba(245, 158, 11, 0.1);
            border: 1px solid rgba(245, 158, 11, 0.3);
            color: var(--gold-light);
            font-size: 0.78rem;
            font-weight: 600;
            margin-bottom: 24px;
        }
        .hero h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(2.5rem, 6vw, 4.2rem);
            line-height: 1.1;
            font-weight: 700;
            color: #fff;
            margin-bottom: 20px;
        }
        .hero h1 span {
            background: linear-gradient(135deg, #fef3c7, #f59e0b, #d4af37);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .hero p {
            font-size: 1.1rem;
            color: var(--text-2);
            max-width: 640px;
            margin: 0 auto 36px;
        }
        .hero-cta {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        /* Showcase Preview Card */
        .showcase {
            max-width: 1080px;
            margin: 40px auto 100px;
            padding: 0 24px;
            position: relative;
            z-index: 1;
        }
        .preview-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 36px;
            backdrop-filter: blur(20px);
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            align-items: center;
        }
        @media(max-width: 860px) {
            .preview-card { grid-template-columns: 1fr; }
        }
        .preview-phone-mockup {
            display: flex;
            justify-content: center;
        }
        .phone-frame-mock {
            width: 320px;
            height: 520px;
            border-radius: 36px;
            border: 4px solid #27272a;
            box-shadow: 0 25px 60px rgba(0,0,0,0.6);
            overflow: hidden;
            background: #120e0a;
            position: relative;
        }
        .phone-frame-mock iframe {
            width: 100%;
            height: 100%;
            border: none;
        }
        .preview-info h3 {
            font-family: 'Cormorant Garamond', serif;
            font-size: 2.2rem;
            color: var(--gold-light);
            margin-bottom: 12px;
        }
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
            max-width: 1100px;
            margin: 0 auto 100px;
            padding: 0 24px;
        }
        .feature-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            transition: all 0.2s ease;
        }
        .feature-card:hover {
            border-color: rgba(245, 158, 11, 0.4);
            transform: translateY(-2px);
        }
        .feature-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: rgba(245, 158, 11, 0.12);
            color: var(--gold-2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }
        .feature-card h4 {
            font-size: 1.05rem;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--text-1);
        }
        .feature-card p {
            font-size: 0.88rem;
            color: var(--text-2);
        }

        footer {
            border-top: 1px solid var(--border);
            padding: 40px 24px;
            text-align: center;
            color: var(--text-3);
            font-size: 0.85rem;
        }
    </style>
</head>
<body>
    <div class="ambient-glow"></div>

    <nav>
        <div class="nav-container">
            <a href="/" class="brand">
                <div class="brand-icon">
                    <i data-lucide="sparkles" style="width:20px;height:20px;"></i>
                </div>
                <div class="brand-name">Berkah Bahagia</div>
            </a>
            <div class="nav-actions">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-gold">
                        <i data-lucide="layout-dashboard" style="width:16px;height:16px;"></i>
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-ghost">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-gold">Daftar Sekarang</a>
                @endauth
            </div>
        </div>
    </nav>

    {{-- Hero Section --}}
    <section class="hero">
        <div class="badge">
            <i data-lucide="gem" style="width:14px;height:14px;"></i>
            SaaS Undangan Pernikahan Digital Multi-Template
        </div>
        <h1>
            Bagikan Momen Sakral dengan <span>Keanggunan Abadi</span>
        </h1>
        <p>
            Platform undangan digital pernikahan tanpa sistem langganan. Beli sekali dengan saldo dompet, aktif 365 hari, dilengkapi fitur RSVP interaktif, ucapan doa, amplop digital, dan pilihan template premium.
        </p>
        <div class="hero-cta">
            <a href="{{ route('register') }}" class="btn btn-gold" style="padding:14px 28px;font-size:0.95rem;">
                <i data-lucide="heart-handshake" style="width:18px;height:18px;"></i>
                Mulai Buat Undangan
            </a>
            <a href="/u/sekar-aby?code=DUMMY-P0001" target="_blank" class="btn btn-ghost" style="padding:14px 28px;font-size:0.95rem;">
                <i data-lucide="external-link" style="width:18px;height:18px;"></i>
                Lihat Demo Template Sekar & Aby
            </a>
        </div>
    </section>

    {{-- Showcase Section --}}
    <section class="showcase">
        <div class="preview-card">
            <div class="preview-info">
                <div style="font-size:0.78rem;font-weight:700;color:var(--gold-2);letter-spacing:0.1em;text-transform:uppercase;margin-bottom:8px;">
                    Template Unggulan
                </div>
                <h3>Sekar & Aby</h3>
                <p style="color:var(--text-2);margin-bottom:24px;font-size:0.95rem;">
                    Desain floral magnolia klasik dengan palet warm gold & earthy cream. Sempurna untuk pernikahan tradisional-modern yang intim dan sarat makna.
                </p>
                <div style="display:flex;flex-direction:column;gap:12px;margin-bottom:28px;">
                    <div style="display:flex;align-items:center;gap:10px;font-size:0.88rem;color:var(--text-1);">
                        <i data-lucide="check" style="width:16px;height:16px;color:#10b981;"></i>
                        Opening Gate Interaktif dengan Nama Tamu Khusus
                    </div>
                    <div style="display:flex;align-items:center;gap:10px;font-size:0.88rem;color:var(--text-1);">
                        <i data-lucide="check" style="width:16px;height:16px;color:#10b981;"></i>
                        Konfirmasi Kehadiran (RSVP) & Hitung Mundur Hari-H
                    </div>
                    <div style="display:flex;align-items:center;gap:10px;font-size:0.88rem;color:var(--text-1);">
                        <i data-lucide="check" style="width:16px;height:16px;color:#10b981;"></i>
                        Amplop Digital (Salin Rekening BCA & Bank Mandiri)
                    </div>
                </div>
                <a href="/u/sekar-aby?code=DUMMY-P0001" target="_blank" class="btn btn-gold">
                    <i data-lucide="eye" style="width:16px;height:16px;"></i>
                    Coba Live Demo Sekarang
                </a>
            </div>
            <div class="preview-phone-mockup">
                <div class="phone-frame-mock">
                    <iframe src="/u/sekar-aby?code=DUMMY-P0001" title="Sekar & Aby Preview"></iframe>
                </div>
            </div>
        </div>
    </section>

    {{-- Features Grid --}}
    <section class="features-grid">
        <div class="feature-card">
            <div class="feature-icon"><i data-lucide="wallet" style="width:22px;height:22px;"></i></div>
            <h4>One-Time Purchase</h4>
            <p>Tidak ada tagihan bulanan berulang. Cukup isi saldo dompet, beli template sesuai selera, aktif selama 365 hari penuh.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon"><i data-lucide="layers" style="width:22px;height:22px;"></i></div>
            <h4>Multi-Template Fleksibel</h4>
            <p>Arsitektur modular yang memungkinkan ragam template dengan estetika visual berbeda tanpa merombak sistem data utama.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon"><i data-lucide="user-check" style="width:22px;height:22px;"></i></div>
            <h4>Manajemen Tamu & RSVP</h4>
            <p>Kirimkan link undangan personal untuk setiap tamu dengan kode khusus. Pantau konfirmasi kehadiran secara real-time.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon"><i data-lucide="shield-check" style="width:22px;height:22px;"></i></div>
            <h4>Aman & Bebas Spam</h4>
            <p>Setiap ucapan doa disanitasi dari ancaman XSS, bukti transfer tersimpan privat, dan privasi pasangan terjaga.</p>
        </div>
    </section>

    <footer>
        <p>&copy; {{ date('Y') }} Berkah Bahagia. Platform Undangan Pernikahan Digital Multi-Template.</p>
    </footer>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
