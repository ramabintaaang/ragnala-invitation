import React, { useState, useEffect, useMemo } from 'react';
import { createRoot } from 'react-dom/client';
import { motion, AnimatePresence } from 'framer-motion';
import OrbitImages from './OrbitImages';
import { 
    Sparkles, 
    Heart, 
    Music, 
    Smartphone, 
    ShieldCheck, 
    Wallet, 
    Eye, 
    ArrowRight, 
    Check, 
    X,
    ExternalLink,
    Palette,
    Layers,
    UserCheck,
    Send,
    ChevronLeft,
    ChevronRight,
    Copy,
    CheckCircle2,
    Calendar,
    MapPin,
    QrCode,
    MessageCircle,
    Star,
    Flame,
    Share2,
    Compass,
    SlidersHorizontal,
    Play,
    Pause,
    ChevronDown,
    HelpCircle,
    Clock,
    Printer,
    Users,
    Gift,
    PhoneCall,
    Award,
    Settings2,
    BookOpen,
    Image,
    MessageSquare,
    Pin,
    ToggleRight,
    Volume2,
    Navigation,
    CreditCard,
    Search,
    Filter,
    ArrowUpRight,
    Tag,
    Camera
} from 'lucide-react';

/* ── DATA: KATEGORI & KOLEKSI TEMPLATE RESMI ──────────────────────── */
const LANDING_BOOTSTRAP = (() => {
    try {
        const el = document.getElementById('landing-bootstrap-data');
        return el ? JSON.parse(el.textContent || '{}') : {};
    } catch (e) {
        return {};
    }
})();

const LANDING_SETTINGS = {
    whatsapp_number: '6281234567890',
    concierge_price: 149000,
    concierge_title: 'Paket Terima Jadi (Dibuatkan Admin)',
    concierge_subtitle: 'Tidak sempat isi data sendiri? Kirim foto & detail acara via WhatsApp, tim kami buatkan sampai beres + akses Portal PIN untuk sebar WA & pantau RSVP.',
    diy_title: 'Paket Mandiri (Buat Sendiri)',
    diy_subtitle: 'Cocok untuk Anda yang ingin merangkai dan mengedit undangan secara mandiri lewat dashboard kapan saja.',
    hero_kicker: 'Platform Undangan Pernikahan Digital Eksklusif',
    ...(LANDING_BOOTSTRAP.settings || {}),
};

const formatRupiahNumber = (num) => Number(num || 0).toLocaleString('id-ID');

const buildConciergeWaUrl = (templateName = null) => {
    const wa = (LANDING_SETTINGS.whatsapp_number || '6281234567890').replace(/\D+/g, '');
    const msg = templateName
        ? `Halo Admin Invitation by Ragnala, saya tertarik pesan Paket Terima Jadi (Dibuatkan Admin) dengan template "${templateName}". Mohon info langkah selanjutnya ya!`
        : 'Halo Admin Invitation by Ragnala, saya ingin pesan undangan Paket Terima Jadi (Dibuatkan Admin). Mohon dibantu info prosesnya ya!';
    return `https://wa.me/${wa}?text=${encodeURIComponent(msg)}`;
};

const DEFAULT_CATEGORY_TREE = [
    {
        id: 'wedding',
        label: 'Wedding',
        children: [
            { id: 'wedding-adat', label: 'Adat & Budaya Nusantara' },
            { id: 'luxury', label: 'Luxury & Premium' },
            { id: 'wedding-modern', label: 'Modern & Minimalis' },
        ],
    },
    {
        id: 'syukuran',
        label: 'Syukuran & Walimah',
        children: [
            { id: 'khitanan', label: 'Khitanan' },
            { id: 'aqiqah', label: 'Aqiqah & Kelahiran' },
        ],
    },
];

const CATEGORY_TREE = (Array.isArray(LANDING_BOOTSTRAP.categories) && LANDING_BOOTSTRAP.categories.length > 0)
    ? LANDING_BOOTSTRAP.categories
    : DEFAULT_CATEGORY_TREE;

const DEFAULT_TEMPLATES = [
    {
        id: 'asmaraloka',
        name: 'Asmaraloka',
        category: 'wedding-adat',
        categoryName: 'Adat & Budaya Nusantara',
        parentCategory: 'wedding',
        parentCategoryName: 'Wedding',
        categoryLabel: 'Wedding • Adat & Budaya Nusantara',
        series: 'Royal Javanese Heritage',
        tag: 'Klasik Jawa Keraton',
        description: 'Paduan keanggunan motif keraton Jawa, beludru hitam beraksen emas foil 24K, dan filosofi cinta sakral abadi.',
        cover: '/images/templates/covers/asmaraloka.svg',
        badgeBg: 'bg-[#FEF2EE]',
        badgeText: 'text-[#991B1B]',
        accent: '#D6A850',
        palette: ['#D6A850', '#1A1A1A', '#8E8F51'],
        price: 'Rp 99.000',
        demoUrl: '/demo/asmaraloka?to=Bpk.+Budi+Santoso',
        features: ['Split-Screen Desktop', 'Musik Autoplay', 'Studio Kreasi', 'Wedding Photobooth'],
    },
    {
        id: 'arunika',
        name: 'Arunika',
        category: 'wedding-adat',
        categoryName: 'Adat & Budaya Nusantara',
        parentCategory: 'wedding',
        parentCategoryName: 'Wedding',
        categoryLabel: 'Wedding • Adat & Budaya Nusantara',
        series: 'Heritage Royal Wayang',
        tag: 'Burgundy & Wayang Klasik',
        description: 'Romansa klasik pewayangan Rama & Shinta berbalut warna merah marun burgundy megah (#934b60), gunungan animasi, dan aksen emas keraton.',
        cover: '/images/templates/covers/arunika.svg',
        badgeBg: 'bg-[#FAF8F7]',
        badgeText: 'text-[#934B60]',
        accent: '#934B60',
        palette: ['#934B60', '#E0AF34', '#FFF8ED'],
        price: 'Rp 99.000',
        demoUrl: '/demo/arunika?to=Bpk.+Budi+Santoso',
        features: ['Split-Screen Desktop', 'Gunungan Animasi', 'Studio Kreasi', 'Wedding Photobooth'],
    },
    {
        id: 'renjana',
        name: 'Renjana',
        category: 'luxury',
        categoryName: 'Luxury & Premium',
        parentCategory: 'wedding',
        parentCategoryName: 'Wedding',
        categoryLabel: 'Wedding • Luxury & Premium',
        series: 'Luxury Botanical Series',
        tag: 'Deep Emerald & Gold',
        description: 'Sentuhan kemewahan enchanted botanical garden dengan dominasi emerald teal mendalam, video gerbang istana, dan melodi romantis.',
        cover: '/images/templates/covers/renjana.svg',
        badgeBg: 'bg-[#E0F8EF]',
        badgeText: 'text-[#065F46]',
        accent: '#1F6D71',
        palette: ['#1F6D71', '#5F726D', '#DFAC42'],
        price: 'Rp 99.000',
        demoUrl: '/demo/renjana?to=Bpk.+Budi+Santoso',
        features: ['Split-Screen Desktop', 'Video Motion Gerbang', 'Studio Kreasi', 'Wedding Photobooth'],
    },
    {
        id: 'nilanjana',
        name: 'Nilanjana',
        category: 'luxury',
        categoryName: 'Luxury & Premium',
        parentCategory: 'wedding',
        parentCategoryName: 'Wedding',
        categoryLabel: 'Wedding • Luxury & Premium',
        series: 'Lembayung Royal Blue',
        tag: 'Dusty Blue Serenity',
        description: 'Kemewahan dusty blue serenity berpadu ornamen air mancur klasik, bingkai lengkung agung, dan bunga sticky botanikal dari awal sampai akhir.',
        cover: '/images/templates/covers/nilanjana.svg',
        badgeBg: 'bg-[#E1F8F0]',
        badgeText: 'text-[#065F46]',
        accent: '#2563EB',
        palette: ['#687E96', '#9DB2C6', '#DFAC42'],
        price: 'Rp 99.000',
        demoUrl: '/demo/nilanjana?to=Bpk.+Budi+Santoso',
        features: ['Split-Screen Desktop', 'Sticky Botanical', 'Wedding Photobooth', 'RSVP Real-time'],
    },
    {
        id: 'gitasmara',
        name: 'Gitasmara',
        category: 'luxury',
        categoryName: 'Luxury & Premium',
        parentCategory: 'wedding',
        parentCategoryName: 'Wedding',
        categoryLabel: 'Wedding • Luxury & Premium',
        series: 'Symphony of Romance',
        tag: 'Grand Piano & Dusty Rose',
        description: 'Harmoni musik klasik berbalut ilustrasi grand piano antik, biola, mawar vintage bernuansa dusty rose blush (#954557), dan aksen rose gold.',
        cover: '/images/templates/covers/gitasmara.svg',
        badgeBg: 'bg-[#FDECE7]',
        badgeText: 'text-[#BE123C]',
        accent: '#954557',
        palette: ['#954557', '#B86277', '#D8A48F'],
        price: 'Rp 99.000',
        demoUrl: '/demo/gitasmara?to=Bpk.+Budi+Santoso',
        features: ['Split-Screen Desktop', 'Audio Klasik Syahdu', 'Studio Kreasi', 'Wedding Photobooth'],
    },
    {
        id: 'khitanan-1',
        name: 'Khitanan 1',
        category: 'khitanan',
        categoryName: 'Khitanan',
        parentCategory: 'syukuran',
        parentCategoryName: 'Syukuran & Walimah',
        categoryLabel: 'Syukuran & Walimah • Khitanan',
        series: 'Islamic Nusantara Heritage',
        tag: 'Khitanan Zamrud Emas',
        description: 'Undangan Walimatul Khitan bernuansa hijau zamrud (Emerald Sanctuary) berpadu aksen emas & ivory hangat, doa anak sholeh, Split-Screen Desktop, dan Studio Kreasi.',
        cover: '/images/templates/covers/khitanan-1.svg',
        badgeBg: 'bg-[#E0F8EF]',
        badgeText: 'text-[#065F46]',
        accent: '#0B4F3F',
        palette: ['#0B4F3F', '#D4A84B', '#FBF7EE'],
        price: 'Rp 89.000',
        demoUrl: '/demo/khitanan-1?to=Bpk.+Budi+Santoso',
        features: ['Split-Screen Desktop', 'Doa Walimatul Khitan', 'Studio Kreasi', 'Photobooth Acara'],
    },
    {
        id: 'khitanan-2',
        name: 'Khitanan 2',
        category: 'khitanan',
        categoryName: 'Khitanan',
        parentCategory: 'syukuran',
        parentCategoryName: 'Syukuran & Walimah',
        categoryLabel: 'Syukuran & Walimah • Khitanan',
        series: 'Seri Lentera Langit',
        tag: 'Royal Sapphire Gold',
        description: 'Undangan Walimatul Khitan bernuansa Royal Sapphire (#122645) berpadu champagne gold & sky ivory dengan ornamen bintang segi delapan Islami.',
        cover: '/images/templates/covers/khitanan-2.svg',
        badgeBg: 'bg-[#EFF6FF]',
        badgeText: 'text-[#1E3A8A]',
        accent: '#122645',
        palette: ['#122645', '#D4A553', '#F6F9FC'],
        price: 'Rp 89.000',
        demoUrl: '/demo/khitanan-2?to=Bpk.+Budi+Santoso',
        features: ['Split-Screen Desktop', 'Sapphire Arch Gallery', 'Studio Kreasi', 'Photobooth Acara'],
    },
    {
        id: 'elegant-ivory',
        name: 'Elegant Ivory',
        category: 'wedding-modern',
        categoryName: 'Modern & Minimalis',
        parentCategory: 'wedding',
        parentCategoryName: 'Wedding',
        categoryLabel: 'Wedding • Modern & Minimalis',
        series: 'Modern Minimalist Collection',
        tag: 'Clean Ivory & Black',
        description: 'Kesederhanaan mewah dengan palet warna ivory dan hitam, tipografi modern, dan estetika bersih kontemporer untuk pasangan modern.',
        cover: '/images/templates/covers/elegant-ivory.svg',
        badgeBg: 'bg-[#FAF8F7]',
        badgeText: 'text-[#18181B]',
        accent: '#18181B',
        palette: ['#18181B', '#F5F0E8', '#71717A'],
        price: 'Rp 95.000',
        demoUrl: '/demo/asmaraloka?to=Bpk.+Budi+Santoso',
        features: ['Split-Screen Desktop', 'Tipografi Minimalis', 'Studio Kreasi', 'Buku Doa Tamu'],
    },
];

const TEMPLATES = (Array.isArray(LANDING_BOOTSTRAP.templates) && LANDING_BOOTSTRAP.templates.length > 0)
    ? LANDING_BOOTSTRAP.templates
    : DEFAULT_TEMPLATES;

/* ── DATA: SURAT BAHAGIA / TESTIMONI (ENVELOPE) ───────────────────── */
const TESTIMONIALS = [
    {
        couple: 'Arya Bagaskara & Clarissa Putri',
        avatar: '/templates/asmaraloka/bride.jpg',
        date: '12 Oktober 2024 • Plataran Heritage Borobudur',
        template: 'Template Asmaraloka (Royal Javanese)',
        quote: 'Format Split-Screen Editorial di desktop dan fitur Studio Kreasi sangat berkelas! Tamu-tamu kehormatan kami sangat terkesan dengan tata letak undangan yang rapi dan personalisasi nama tanpa batas.',
        rating: 5,
    },
    {
        couple: 'Sarah Mitchell & Dimas Pratama',
        avatar: '/templates/arunika/bride.jpg',
        date: '18 Mei 2024 • Plataran Dharmawangsa',
        template: 'Template Arunika (Sage Botanical)',
        quote: 'Model sekali bayar tanpa langganan bulanan membuat kami tenang mengelola undangan jauh-jauh hari. Generator WhatsApp mempermudah pengiriman ke 600 tamu hanya dalam hitungan menit.',
        rating: 5,
    },
    {
        couple: 'Nadia Larasati & Kevin Sanjaya',
        avatar: '/templates/nilanjana/bride.jpg',
        date: '22 September 2024 • The Mulia Bali',
        template: 'Template Nilanjana (Royal Blue)',
        quote: 'Musik otomatis menyala anggun saat amplop virtual dibuka. Ornamen botanikalnya sticky menghiasi layar dari awal sampai penutup. Pengalaman visual yang sangat mewah!',
        rating: 5,
    },
];

/* ── DATA: FAQ TENTANG KAMI ───────────────────────────────────────── */
const ABOUT_FAQS = [
    {
        q: 'Mengapa bertransformasi menjadi Invitation by Ragnala?',
        a: 'Transformasi ini menandai langkah besar kami masuk ke dalam ekosistem kreatif dan teknologi Ragnala (ragnala.com) bersama Photobooth by Ragnala dan Tech by Ragnala. Nama Ragnala membawa semangat kehangatan keluarga serta komitmen menghadirkan inovasi seperti Studio Kreasi, Wedding Photobooth, dan Arsitektur Split-Screen Editorial.'
    },
    {
        q: 'Apakah data akun dan undangan yang dibuat sebelumnya tetap aman?',
        a: 'Sangat aman dan utuh 100%. Seluruh database, riwayat transaksi saldo dompet, dan link undangan publik tetap aktif dan terhubung sempurna tanpa ada kendala migrasi.'
    },
    {
        q: 'Kapan platform ini pertama kali berdiri?',
        a: 'Platform ini pertama kali dirintis pada tahun 2022, berawal dari visi menghadirkan layanan undangan pernikahan digital yang jujur dengan model pembelian sekali bayar (one-time purchase) tanpa biaya sewa bulanan.'
    },
    {
        q: 'Apa yang membedakan Invitation by Ragnala dari platform undangan digital lainnya?',
        a: 'Empat keunggulan utama kami: (1) Model sekali bayar aktif 365 hari penuh tanpa langganan paksa, (2) Tata letak Desktop Split-Screen Editorial yang berstandar majalah pernikahan mewah, (3) Fitur Studio Kreasi live sandbox untuk uji coba langsung sebelum membeli, dan (4) Wedding Photobooth interaktif langsung di undangan dengan 5 filter warna & photostrip 3-pose bertema pengantin.'
    },
    {
        q: 'Di mana basis operasional Invitation by Ragnala?',
        a: 'Kami melayani pasangan pengantin di seluruh penjuru Indonesia dan mancanegara secara digital, dengan studio kreatif dan pusat operasional teknologi di Indonesia di bawah naungan Ragnala.'
    }
];

/* ── DATA: FAQ HARGA & TRANSAKSI ──────────────────────────────────── */
const PRICING_FAQS = [
    {
        q: 'Apakah benar-benar tidak ada biaya langganan bulanan?',
        a: 'Benar 100%. Di Invitation by Ragnala, kami menolak sistem langganan bulanan yang membebani calon pengantin. Anda hanya membayar satu kali saat membeli template, dan undangan Anda akan aktif penuh selama 1 tahun (365 hari) terhitung sejak tanggal transaksi.'
    },
    {
        q: 'Bagaimana cara pembayaran dan pengisian saldo dompet (wallet)?',
        a: 'Anda cukup melakukan pengajuan top-up di dashboard dan transfer ke rekening bank resmi kami (BCA, Mandiri, dll.). Tim admin akan memverifikasi dan saldo dompet Anda akan bertambah secara instan untuk membeli template kapan pun.'
    },
    {
        q: 'Apakah ada biaya tambahan jika saya ingin mengedit data atau foto setelah publikasi?',
        a: 'Sama sekali tidak ada biaya tambahan! Anda bebas mengubah foto prewedding, nama mempelai, susunan acara, maupun teks doa kapan saja tanpa memotong saldo dompet Anda lagi.'
    },
    {
        q: 'Berapa banyak kuota tamu yang bisa saya kirimkan?',
        a: 'Tak terbatas (Unlimited)! Anda dapat membuat tautan personal untuk 100, 500, hingga ribuan tamu undangan tanpa ada batasan kuota sama sekali.'
    },
    {
        q: 'Apakah saya bisa berkonsultasi dulu sebelum membeli?',
        a: 'Tentu saja! Anda bisa langsung berkonsultasi secara gratis dengan Tim Wedding Consultant kami melalui WhatsApp untuk mendapatkan rekomendasi tema yang paling serasi dengan konsep resepsi pernikahan Anda.'
    }
];

/* ── REUSABLE ACCORDION ITEM ──────────────────────────────────────── */
function FaqItem({ q, a }) {
    const [open, setOpen] = useState(false);
    return (
        <div className="border border-[#F0EBE8] rounded-2xl bg-white overflow-hidden transition-all duration-200">
            <button 
                type="button" 
                onClick={() => setOpen(!open)}
                className="w-full p-5 sm:p-6 text-left flex items-center justify-between gap-4 font-bold text-[#18181B] hover:text-[#059669] transition-colors">
                <span className="text-sm sm:text-base leading-snug">{q}</span>
                <div className={`w-8 h-8 rounded-full bg-[#FAF8F7] flex items-center justify-center flex-shrink-0 transition-transform duration-200 ${open ? 'rotate-180 bg-[#E1F8F0] text-[#059669]' : 'text-[#71717A]'}`}>
                    <ChevronDown className="w-4 h-4" />
                </div>
            </button>
            <AnimatePresence>
                {open && (
                    <motion.div 
                        initial={{ height: 0, opacity: 0 }}
                        animate={{ height: 'auto', opacity: 1 }}
                        exit={{ height: 0, opacity: 0 }}
                        transition={{ duration: 0.25, ease: "easeInOut" }}>
                        <div className="px-5 sm:px-6 pb-6 text-xs sm:text-sm text-[#71717A] leading-relaxed border-t border-[#F0EBE8]/50 pt-4">
                            {a}
                        </div>
                    </motion.div>
                )}
            </AnimatePresence>
        </div>
    );
}

/* ── ILUSTRASI VEKTOR MEGA MENU (MENGGANTIKAN IKON KECIL GENERIK) ──── */
function DigitalInvitationIllustration() {
    return (
        <svg viewBox="0 0 200 90" className="w-full h-full" fill="none" xmlns="http://www.w3.org/2000/svg">
            {/* Desktop Mockup Frame on Left */}
            <g transform="translate(18, 12)">
                <rect x="0" y="0" width="94" height="60" rx="6" fill="#FFFFFF" stroke="#D1FAE5" strokeWidth="1.5" />
                <path d="M 0 6 C 0 2.68 2.68 0 6 0 L 88 0 C 91.32 0 94 2.68 94 6 L 94 12 L 0 12 Z" fill="#F0FDF4" />
                <circle cx="8" cy="6" r="1.8" fill="#F87171" />
                <circle cx="14" cy="6" r="1.8" fill="#FBBF24" />
                <circle cx="20" cy="6" r="1.8" fill="#34D399" />
                {/* Left Editorial Frame (Split-Screen) */}
                <rect x="4" y="15" width="46" height="40" rx="3" fill="#1A1A1A" />
                <circle cx="27" cy="30" r="8" fill="#D6A850" fillOpacity="0.4" />
                <path d="M 27 24 C 23 27, 23 33, 27 36 C 31 33, 31 27, 27 24 Z" fill="#D6A850" />
                <rect x="12" y="42" width="30" height="2" rx="1" fill="#D6A850" />
                <rect x="16" y="47" width="22" height="1.5" rx="0.75" fill="#FFFFFF" fillOpacity="0.6" />
                {/* Right Content Frame */}
                <rect x="54" y="16" width="35" height="4" rx="2" fill="#059669" />
                <rect x="54" y="23" width="28" height="2" rx="1" fill="#A7F3D0" />
                <rect x="54" y="28" width="32" height="2" rx="1" fill="#E2E8F0" />
                <rect x="54" y="33" width="20" height="2" rx="1" fill="#E2E8F0" />
                <rect x="54" y="42" width="26" height="8" rx="4" fill="#059669" />
                {/* Desktop Stand */}
                <path d="M 40 60 L 54 60 L 57 66 L 37 66 Z" fill="#CBD5E1" />
                <rect x="32" y="66" width="30" height="2.5" rx="1.2" fill="#94A3B8" />
            </g>

            {/* Mobile Phone Mockup on Right (Overlapping) */}
            <g transform="translate(122, 10)">
                <rect x="0" y="0" width="44" height="70" rx="8" fill="#FFFFFF" stroke="#059669" strokeWidth="1.8" />
                <rect x="2.5" y="3" width="39" height="64" rx="6" fill="#F8FAFC" />
                <rect x="15" y="5" width="14" height="2" rx="1" fill="#CBD5E1" />
                <rect x="4.5" y="9" width="35" height="24" rx="4" fill="#059669" />
                <circle cx="22" cy="20" r="6" fill="#FFFFFF" fillOpacity="0.3" />
                <circle cx="22" cy="20" r="3" fill="#DFAC42" />
                <rect x="7" y="37" width="30" height="3" rx="1.5" fill="#18181B" />
                <rect x="10" y="43" width="24" height="2" rx="1" fill="#94A3B8" />
                <rect x="8" y="50" width="28" height="8" rx="4" fill="#DFAC42" />
                <rect x="14" y="53" width="16" height="2" rx="1" fill="#FFFFFF" />
            </g>

            {/* Floating Music Notes & Sparkles */}
            <g transform="translate(170, 24)">
                <circle cx="8" cy="8" r="7" fill="#FEF3C7" />
                <path d="M 6 11 L 6 6 L 11 4 L 11 9 M 6 11 A 1.5 1.5 0 1 1 3 11 A 1.5 1.5 0 1 1 6 11 M 11 9 A 1.5 1.5 0 1 1 8 9 A 1.5 1.5 0 1 1 11 9" stroke="#D97706" strokeWidth="1.2" fill="#D97706" />
            </g>
            <circle cx="114" cy="20" r="2" fill="#DFAC42" />
            <circle cx="16" cy="45" r="1.5" fill="#059669" />
        </svg>
    );
}

function PhysicalInvitationIllustration() {
    return (
        <svg viewBox="0 0 200 90" className="w-full h-full" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g transform="translate(26, 12)">
                {/* Back Invitation Board */}
                <rect x="14" y="0" width="96" height="66" rx="5" fill="#FFFFFF" stroke="#FECDD3" strokeWidth="1.2" transform="rotate(-5 62 33)" />
                <rect x="18" y="4" width="88" height="58" rx="3" fill="none" stroke="#DFAC42" strokeWidth="0.8" strokeDasharray="3,2" transform="rotate(-5 62 33)" opacity="0.6" />

                {/* Main Hardcover Folded Card */}
                <rect x="36" y="6" width="94" height="64" rx="5" fill="#FFFDFD" stroke="#E11D48" strokeWidth="1.5" />
                <rect x="40" y="10" width="86" height="56" rx="3" fill="none" stroke="#DFAC42" strokeWidth="1" />
                
                {/* Monogram Crest on Card */}
                <circle cx="83" cy="26" r="9" fill="#FFF1F2" stroke="#DFAC42" strokeWidth="1" />
                <path d="M 83 20 L 85 24 L 89 24 L 86 27 L 87 31 L 83 29 L 79 31 L 80 27 L 77 24 L 81 24 Z" fill="#DFAC42" />

                {/* Calligraphy Lines */}
                <rect x="58" y="40" width="50" height="2.5" rx="1.25" fill="#991B1B" />
                <rect x="66" y="46" width="34" height="2" rx="1" fill="#D97706" />
                <rect x="71" y="51" width="24" height="1.5" rx="0.75" fill="#94A3B8" />

                {/* Crimson & Gold Silk Ribbon Across Fold */}
                <path d="M 36 34 L 130 34" stroke="#BE123C" strokeWidth="4.5" />
                <path d="M 36 34 L 130 34" stroke="#DFAC42" strokeWidth="1" strokeDasharray="2,2" />

                {/* Wax Seal Stamp (Segel Lilin Emboss) */}
                <g transform="translate(83, 34)">
                    <circle cx="0" cy="0" r="11" fill="#991B1B" stroke="#DFAC42" strokeWidth="1.2" />
                    <circle cx="0" cy="0" r="8" fill="#BE123C" />
                    <text x="0" y="3.5" fontFamily="'Cinzel', serif" fontSize="9" fontWeight="bold" fill="#FFF5C2" textAnchor="middle">G</text>
                </g>

                {/* Wax Ribbon Tails */}
                <path d="M 77 42 L 72 56 L 79 53 L 83 56 L 80 43 Z" fill="#991B1B" opacity="0.85" />
                <path d="M 87 42 L 93 56 L 87 53 L 83 56 L 85 43 Z" fill="#BE123C" opacity="0.85" />
            </g>

            {/* Sparkles & Gold Accents */}
            <circle cx="28" cy="22" r="2.5" fill="#DFAC42" />
            <circle cx="178" cy="20" r="3" fill="#F43F5E" />
            <circle cx="172" cy="62" r="2" fill="#DFAC42" />
        </svg>
    );
}

function GuestAssistanceIllustration() {
    return (
        <svg viewBox="0 0 200 90" className="w-full h-full" fill="none" xmlns="http://www.w3.org/2000/svg">
            {/* VIP Honorary Pass Card on Left */}
            <g transform="translate(18, 12)">
                <rect x="0" y="0" width="86" height="64" rx="7" fill="#FFFFFF" stroke="#FDE68A" strokeWidth="1.5" />
                <rect x="36" y="4" width="14" height="3" rx="1.5" fill="#CBD5E1" />
                <rect x="4" y="11" width="78" height="15" rx="3" fill="#FEF3C7" />
                <text x="43" y="21.5" fontFamily="'Outfit', sans-serif" fontSize="7.5" fontWeight="bold" fill="#B45309" textAnchor="middle" letterSpacing="1">TAMU KEHORMATAN</text>
                <rect x="10" y="31" width="45" height="3" rx="1.5" fill="#18181B" />
                <rect x="10" y="37" width="30" height="2" rx="1" fill="#71717A" />
                <rect x="10" y="42" width="22" height="2" rx="1" fill="#D97706" />
                {/* Mini QR Code on Pass */}
                <rect x="58" y="30" width="20" height="20" rx="3" fill="#F8FAFC" stroke="#E2E8F0" strokeWidth="1" />
                <rect x="61" y="33" width="5" height="5" fill="#18181B" />
                <rect x="70" y="33" width="5" height="5" fill="#18181B" />
                <rect x="61" y="42" width="5" height="5" fill="#18181B" />
                <rect x="68" y="42" width="3" height="3" fill="#059669" />
                {/* Status Pill */}
                <rect x="8" y="49" width="36" height="8" rx="4" fill="#ECFDF5" stroke="#A7F3D0" strokeWidth="0.8" />
                <text x="26" y="55" fontFamily="'Outfit', sans-serif" fontSize="5.5" fontWeight="bold" fill="#065F46" textAnchor="middle">✓ VERIFIED</text>
            </g>

            {/* WhatsApp Concierge Message Bubble on Right */}
            <g transform="translate(112, 16)">
                <rect x="0" y="0" width="76" height="54" rx="7" fill="#FFFFFF" stroke="#059669" strokeWidth="1.5" />
                <rect x="0" y="0" width="76" height="15" rx="6" fill="#059669" />
                <circle cx="10" cy="7.5" r="4" fill="#FFFFFF" />
                <path d="M 8.5 7 L 10 8.5 L 12 6" stroke="#059669" strokeWidth="1.2" strokeLinecap="round" strokeLinejoin="round" />
                <text x="18" y="10.5" fontFamily="'Outfit', sans-serif" fontSize="6.5" fontWeight="bold" fill="#FFFFFF">RSVP Concierge</text>
                
                {/* Bubble 1: Incoming RSVP */}
                <rect x="6" y="19" width="54" height="12" rx="3" fill="#E1F8F0" />
                <text x="10" y="27" fontFamily="'Outfit', sans-serif" fontSize="6" fontWeight="bold" fill="#065F46">Konfirmasi: Hadir (2 Pax)</text>
                
                {/* Bubble 2: Wish Received */}
                <rect x="14" y="34" width="56" height="13" rx="3" fill="#F1F5F9" />
                <text x="18" y="42.5" fontFamily="'Outfit', sans-serif" fontSize="5.5" fill="#334155">"Selamat berbahagia! 🎉"</text>
            </g>

            {/* Sparkles */}
            <circle cx="104" cy="18" r="2.5" fill="#DFAC42" />
            <circle cx="108" cy="66" r="2" fill="#059669" />
        </svg>
    );
}

/* ── COMPONENT: NAVBAR DENGAN STICKY ANIMASI & MEGA MENU ──────────── */
function MainNavbar({ currentPath, navigate, isAuth }) {
    const [isScrolled, setIsScrolled] = useState(false);
    const [megaMenuOpen, setMegaMenuOpen] = useState(false);
    const [mobileMenuOpen, setMobileMenuOpen] = useState(false);

    useEffect(() => {
        const handleScroll = () => {
            setIsScrolled(window.scrollY > 20);
        };
        handleScroll();
        window.addEventListener('scroll', handleScroll, { passive: true });
        return () => window.removeEventListener('scroll', handleScroll);
    }, []);

    // Close dropdown on outside click
    useEffect(() => {
        const handleDocClick = (e) => {
            if (!e.target.closest('#megaMenuTrigger') && !e.target.closest('#megaMenuContainer')) {
                setMegaMenuOpen(false);
            }
        };
        document.addEventListener('click', handleDocClick);
        return () => document.removeEventListener('click', handleDocClick);
    }, []);

    return (
        <header className="fixed top-0 left-0 right-0 z-50 pt-3 sm:pt-4 px-3 sm:px-6 pointer-events-none flex justify-center transition-all duration-300">
            <motion.nav 
                animate={{ 
                    scale: isScrolled ? 0.985 : 1,
                    y: isScrolled ? 0 : 0,
                }}
                transition={{ type: "spring", stiffness: 350, damping: 28 }}
                className={`w-full pointer-events-auto transition-all duration-300 rounded-full flex items-center justify-between border ${
                    isScrolled 
                        ? 'max-w-5xl bg-white border-[#EBDCD5] py-2.5 sm:py-3 px-5 sm:px-7 shadow-[0_12px_40px_rgba(220,140,130,0.18)]' 
                        : 'max-w-6xl bg-white border-[#F0EBE8] py-3.5 sm:py-4 px-6 sm:px-8 shadow-[0_4px_20px_rgba(0,0,0,0.03)]'
                }`}>
                
                {/* Brand Logo (24K Gold Horizontal Lockup) */}
                <button 
                    type="button" 
                    onClick={() => navigate('/')} 
                    className="flex items-center gap-2.5 text-left border-0 bg-transparent cursor-pointer p-0 group">
                    <img 
                        src="/images/branding/ragnala-horizontal-gold.svg" 
                        alt="Invitation by Ragnala" 
                        className={`${isScrolled ? 'h-7 sm:h-8' : 'h-8 sm:h-9'} w-auto transition-all duration-300 hover:opacity-95`} 
                    />
                </button>

                {/* Desktop Navigation Links */}
                <div className="hidden md:flex items-center gap-6 lg:gap-8 text-[0.88rem] font-medium text-[#71717A]">
                    
                    {/* Beranda Link */}
                    <button 
                        type="button" 
                        onClick={() => navigate('/')}
                        className={`hover:text-[#18181B] transition-colors border-0 bg-transparent cursor-pointer p-0 ${currentPath === '/' ? 'text-[#059669] font-bold' : ''}`}>
                        Beranda
                    </button>

                    {/* Template Catalog Link */}
                    <button 
                        type="button" 
                        onClick={() => navigate('/template')}
                        className={`hover:text-[#18181B] transition-colors border-0 bg-transparent cursor-pointer p-0 ${currentPath === '/template' ? 'text-[#059669] font-bold' : ''}`}>
                        Template
                    </button>

                    {/* MEGA MENU: LAYANAN */}
                    <div className="relative">
                        <button 
                            id="megaMenuTrigger"
                            type="button" 
                            onClick={() => setMegaMenuOpen(!megaMenuOpen)}
                            className={`inline-flex items-center gap-1.5 hover:text-[#18181B] transition-colors border-0 bg-transparent cursor-pointer p-0 ${megaMenuOpen || currentPath.startsWith('/layanan') ? 'text-[#059669] font-bold' : ''}`}>
                            <span>Layanan</span>
                            <ChevronDown className={`w-3.5 h-3.5 transition-transform duration-200 ${megaMenuOpen ? 'rotate-180 text-[#059669]' : ''}`} />
                        </button>

                        {/* MEGA MENU DROPDOWN PANEL (SOLID WHITE BACKGROUND, 0% TRANSPARAN) */}
                        <AnimatePresence>
                            {megaMenuOpen && (
                                <motion.div 
                                    id="megaMenuContainer"
                                    initial={{ opacity: 0, y: 12, scale: 0.97 }}
                                    animate={{ opacity: 1, y: 0, scale: 1 }}
                                    exit={{ opacity: 0, y: 8, scale: 0.97 }}
                                    transition={{ duration: 0.2, ease: "easeOut" }}
                                    className="absolute -left-28 lg:-left-20 top-12 w-[820px] max-w-[94vw] bg-white border border-[#EBDCD5] rounded-[32px] p-6 sm:p-7 shadow-[0_24px_70px_rgba(0,0,0,0.16),0_6px_24px_rgba(220,140,130,0.12)] z-50">
                                    
                                    {/* Header info */}
                                    <div className="flex items-center justify-between mb-5 pb-3 border-b border-[#F0EBE8]">
                                        <div className="flex items-center gap-2">
                                            <span className="text-[0.68rem] font-black uppercase tracking-wider text-[#991B1B] bg-[#FEF2EE] px-2.5 py-0.5 rounded-full">
                                                Ragnala Suite
                                            </span>
                                            <span className="text-xs font-bold text-[#18181B]">Koleksi Solusi Undangan Pernikahan</span>
                                        </div>
                                        <span className="text-[0.72rem] text-[#71717A]">Pilih layanan untuk eksplorasi</span>
                                    </div>

                                    <div className="grid grid-cols-1 md:grid-cols-3 gap-5">
                                        
                                        {/* Layanan 1: Undangan Digital (DENGAN ILUSTRASI VEKTOR) */}
                                        <div 
                                            onClick={() => { setMegaMenuOpen(false); navigate('/template'); }}
                                            className="p-4 rounded-2xl bg-[#FAFAF9] hover:bg-[#F5F2EF] border border-[#E7E2DF] hover:border-[#059669] transition-all duration-300 cursor-pointer flex flex-col justify-between group shadow-sm hover:shadow-md">
                                            <div>
                                                {/* Ilustrasi Vektor Visual Undangan Digital */}
                                                <div className="w-full h-28 rounded-xl overflow-hidden mb-3.5 bg-gradient-to-br from-[#ECFDF5] via-[#F0FDF4] to-[#E6F7EF] border border-[#A7F3D0]/60 flex items-center justify-center relative group-hover:scale-[1.02] transition-transform">
                                                    <DigitalInvitationIllustration />
                                                </div>

                                                <div className="flex items-center justify-between mb-1.5">
                                                    <div className="font-bold text-[#18181B] text-sm group-hover:text-[#059669] transition-colors">
                                                        Undangan Digital
                                                    </div>
                                                    <span className="text-[0.65rem] font-extrabold px-2 py-0.5 rounded-full bg-[#E1F8F0] text-[#065F46]">
                                                        {TEMPLATES.length} Desain
                                                    </span>
                                                </div>
                                                <p className="text-xs text-[#71717A] leading-relaxed">
                                                    Format Split-Screen Desktop, musik latar, Studio Kreasi live, dan amplop digital QRIS.
                                                </p>
                                            </div>
                                            <div className="mt-4 pt-3 border-t border-[#E7E2DF]/60 text-xs font-bold text-[#059669] flex items-center gap-1 group-hover:gap-1.5 transition-all">
                                                <span>Buka Katalog Desain</span>
                                                <ArrowRight className="w-3.5 h-3.5" />
                                            </div>
                                        </div>

                                        {/* Layanan 2: Undangan Fisik & Hardcover (DENGAN ILUSTRASI WAX SEAL) */}
                                        <div 
                                            onClick={() => { setMegaMenuOpen(false); navigate('/layanan/undangan-fisik'); }}
                                            className="p-4 rounded-2xl bg-[#FAFAF9] hover:bg-[#F5F2EF] border border-[#E7E2DF] hover:border-[#BE123C] transition-all duration-300 cursor-pointer flex flex-col justify-between group shadow-sm hover:shadow-md">
                                            <div>
                                                {/* Ilustrasi Vektor Visual Undangan Fisik & Wax Seal */}
                                                <div className="w-full h-28 rounded-xl overflow-hidden mb-3.5 bg-gradient-to-br from-[#FFF1F2] via-[#FEF2EE] to-[#FDE8E8] border border-[#FECDD3]/60 flex items-center justify-center relative group-hover:scale-[1.02] transition-transform">
                                                    <PhysicalInvitationIllustration />
                                                </div>

                                                <div className="flex items-center justify-between mb-1.5">
                                                    <div className="font-bold text-[#18181B] text-sm group-hover:text-[#991B1B] transition-colors">
                                                        Undangan Cetak & Fisik
                                                    </div>
                                                    <span className="text-[0.65rem] font-extrabold px-2 py-0.5 rounded-full bg-[#FEF2EE] text-[#991B1B]">
                                                        Segera Hadir
                                                    </span>
                                                </div>
                                                <p className="text-xs text-[#71717A] leading-relaxed">
                                                    Hardcover premium, foil emas 24K timbul, custom wax seal, terintegrasi QR barcode digital.
                                                </p>
                                            </div>
                                            <div className="mt-4 pt-3 border-t border-[#E7E2DF]/60 text-xs font-bold text-[#991B1B] flex items-center gap-1 group-hover:gap-1.5 transition-all">
                                                <span>Lihat Preview Hardcover</span>
                                                <ArrowRight className="w-3.5 h-3.5" />
                                            </div>
                                        </div>

                                        {/* Layanan 3: Asistensi Tamu & RSVP (DENGAN ILUSTRASI VIP PASS) */}
                                        <div 
                                            onClick={() => { setMegaMenuOpen(false); navigate('/harga'); }}
                                            className="p-4 rounded-2xl bg-[#FAFAF9] hover:bg-[#F5F2EF] border border-[#E7E2DF] hover:border-[#D97706] transition-all duration-300 cursor-pointer flex flex-col justify-between group shadow-sm hover:shadow-md">
                                            <div>
                                                {/* Ilustrasi Vektor Visual Asistensi Tamu & VIP Pass */}
                                                <div className="w-full h-28 rounded-xl overflow-hidden mb-3.5 bg-gradient-to-br from-[#FEF3C7]/40 via-[#FFFBEB] to-[#FEF3C7]/60 border border-[#FDE68A]/70 flex items-center justify-center relative group-hover:scale-[1.02] transition-transform">
                                                    <GuestAssistanceIllustration />
                                                </div>

                                                <div className="flex items-center justify-between mb-1.5">
                                                    <div className="font-bold text-[#18181B] text-sm group-hover:text-[#D97706] transition-colors">
                                                        Asistensi Tamu & RSVP
                                                    </div>
                                                    <span className="text-[0.65rem] font-extrabold px-2 py-0.5 rounded-full bg-[#FEF3C7] text-[#D97706]">
                                                        Layanan VIP
                                                    </span>
                                                </div>
                                                <p className="text-xs text-[#71717A] leading-relaxed">
                                                    Manajemen tamu kehormatan, blast WhatsApp personal, rekap kehadiran live, dan QR check-in.
                                                </p>
                                            </div>
                                            <div className="mt-4 pt-3 border-t border-[#E7E2DF]/60 text-xs font-bold text-[#D97706] flex items-center gap-1 group-hover:gap-1.5 transition-all">
                                                <span>Paket & Konsultasi VIP</span>
                                                <ArrowRight className="w-3.5 h-3.5" />
                                            </div>
                                        </div>

                                    </div>

                                    {/* Mega Menu Bottom Bar */}
                                    <div className="mt-5 pt-3.5 border-t border-[#F0EBE8] flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-[#71717A]">
                                        <div className="flex items-center gap-2">
                                            <Sparkles className="w-3.5 h-3.5 text-[#DFAC42]" />
                                            <span>Ingin paket bundling cetak + digital untuk pernikahanmu?</span>
                                        </div>
                                        <a 
                                            href="https://wa.me/6281234567890?text=Halo%20Tim%20Ragnala%2C%20saya%20ingin%20konsultasi%20mengenai%20layanan%20undangan%20pernikahan..." 
                                            target="_blank" 
                                            rel="noopener noreferrer"
                                            className="text-[#059669] font-bold hover:underline flex items-center gap-1">
                                            <span>Konsultasi Wedding Planner</span>
                                            <ExternalLink className="w-3 h-3" />
                                        </a>
                                    </div>

                                </motion.div>
                            )}
                        </AnimatePresence>
                    </div>

                    {/* Menu Tentang Kami */}
                    <button 
                        type="button" 
                        onClick={() => navigate('/tentang')}
                        className={`hover:text-[#18181B] transition-colors border-0 bg-transparent cursor-pointer p-0 ${currentPath === '/tentang' ? 'text-[#059669] font-bold' : ''}`}>
                        Tentang
                    </button>

                    {/* Menu Harga */}
                    <button 
                        type="button" 
                        onClick={() => navigate('/harga')}
                        className={`hover:text-[#18181B] transition-colors border-0 bg-transparent cursor-pointer p-0 ${currentPath === '/harga' ? 'text-[#059669] font-bold' : ''}`}>
                        Harga
                    </button>

                </div>

                {/* Right Auth / Action */}
                <div className="hidden sm:flex items-center gap-3">
                    {isAuth ? (
                        <a href="/dashboard" className="inline-flex items-center gap-2 bg-[#059669] hover:bg-[#065F46] text-white text-[0.84rem] font-semibold px-5 py-2 rounded-full shadow-[0_4px_14px_rgba(5,150,105,0.25)] hover:shadow-[0_6px_20px_rgba(5,150,105,0.35)] transition-all">
                            <Sparkles className="w-4 h-4" />
                            <span>Buka Dashboard</span>
                        </a>
                    ) : (
                        <>
                            <a href="/login" className="text-[0.85rem] font-medium text-[#3F3F46] hover:text-[#18181B] px-3 py-2">
                                Masuk
                            </a>
                            <a href="/register" className="inline-flex items-center gap-2 bg-[#059669] hover:bg-[#065F46] text-white text-[0.84rem] font-semibold px-5 py-2 rounded-full shadow-[0_4px_14px_rgba(5,150,105,0.25)] hover:shadow-[0_6px_20px_rgba(5,150,105,0.35)] transition-all">
                                <span>Buat Undangan</span>
                                <ArrowRight className="w-3.5 h-3.5" />
                            </a>
                        </>
                    )}
                </div>

                {/* Mobile Toggle Button */}
                <button 
                    type="button" 
                    onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
                    className="md:hidden w-9 h-9 rounded-full bg-[#FAF8F7] flex items-center justify-center text-[#18181B]"
                    aria-label="Toggle Menu">
                    {mobileMenuOpen ? <X className="w-5 h-5" /> : <SlidersHorizontal className="w-5 h-5" />}
                </button>
            </motion.nav>

            {/* Mobile Dropdown Menu */}
            <AnimatePresence>
                {mobileMenuOpen && (
                    <motion.div 
                        initial={{ opacity: 0, y: -10 }}
                        animate={{ opacity: 1, y: 0 }}
                        exit={{ opacity: 0, y: -10 }}
                        className="md:hidden pointer-events-auto fixed inset-x-4 top-20 bg-white border border-[#EBDCD5] rounded-3xl p-5 shadow-2xl flex flex-col gap-3 z-50">
                        <button type="button" onClick={() => { setMobileMenuOpen(false); navigate('/'); }} className="text-left px-3 py-2 text-sm font-semibold text-[#18181B]">Beranda</button>
                        <button type="button" onClick={() => { setMobileMenuOpen(false); navigate('/template'); }} className="text-left px-3 py-2 text-sm font-semibold text-[#18181B] flex items-center justify-between">
                            <span>Katalog Template</span>
                            <span className="text-[0.65rem] bg-[#E1F8F0] text-[#065F46] font-bold px-2 py-0.5 rounded-full">Filter Kategori</span>
                        </button>
                        <div className="border-t border-[#F0EBE8] pt-2">
                            <div className="text-[0.7rem] uppercase font-bold text-[#71717A] px-3 mb-1">Layanan Ragnala</div>
                            <button type="button" onClick={() => { setMobileMenuOpen(false); navigate('/template'); }} className="text-left w-full px-3 py-2 text-sm text-[#3F3F46] flex items-center justify-between">
                                <span>Undangan Digital</span>
                                <span className="text-[0.65rem] bg-[#E1F8F0] text-[#065F46] font-bold px-2 py-0.5 rounded-full">Katalog Penuh</span>
                            </button>
                            <button type="button" onClick={() => { setMobileMenuOpen(false); navigate('/layanan/undangan-fisik'); }} className="text-left w-full px-3 py-2 text-sm text-[#3F3F46] flex items-center justify-between">
                                <span>Undangan Fisik & Hardcover</span>
                                <span className="text-[0.65rem] bg-[#FEF2EE] text-[#991B1B] font-bold px-2 py-0.5 rounded-full">Coming Soon</span>
                            </button>
                            <button type="button" onClick={() => { setMobileMenuOpen(false); navigate('/harga'); }} className="text-left w-full px-3 py-2 text-sm text-[#3F3F46] flex items-center justify-between">
                                <span>Asistensi Tamu & RSVP Prioritas</span>
                                <span className="text-[0.65rem] bg-[#FEF3C7] text-[#D97706] font-bold px-2 py-0.5 rounded-full">VIP</span>
                            </button>
                        </div>
                        <div className="border-t border-[#F0EBE8] pt-2 flex flex-col gap-1">
                            <button type="button" onClick={() => { setMobileMenuOpen(false); navigate('/tentang'); }} className="text-left px-3 py-2 text-sm font-semibold text-[#18181B]">Tentang Kami (Kisah Ragnala)</button>
                            <button type="button" onClick={() => { setMobileMenuOpen(false); navigate('/harga'); }} className="text-left px-3 py-2 text-sm font-semibold text-[#18181B]">Daftar Harga & Konsultasi</button>
                        </div>
                        <div className="border-t border-[#F0EBE8] pt-3 flex gap-2">
                            <a href="/login" className="flex-1 text-center py-2.5 rounded-full border border-[#F0EBE8] text-sm font-medium">Masuk</a>
                            <a href="/register" className="flex-1 text-center py-2.5 rounded-full bg-[#059669] text-white text-sm font-semibold">Buat Undangan</a>
                        </div>
                    </motion.div>
                )}
            </AnimatePresence>
        </header>
    );
}

/* ── COMPONENT: FOOTER BERSAMA ────────────────────────────────────── */
function MainFooter({ navigate }) {
    return (
        <footer className="relative bg-white pt-16 pb-12 sm:pb-20 px-6 sm:px-12 overflow-hidden border-t border-[#F0EBE8]">
            <div className="max-w-6xl mx-auto relative z-10">
                <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-10 mb-16">
                    
                    {/* Col 1: Brand Info */}
                    <div className="sm:col-span-2">
                        <button type="button" onClick={() => navigate('/')} className="inline-block mb-3 border-0 bg-transparent p-0 cursor-pointer">
                            <img 
                                src="/images/branding/ragnala-horizontal-gold.svg" 
                                alt="Invitation by Ragnala" 
                                className="h-9 sm:h-10 w-auto hover:opacity-90 transition-opacity" 
                            />
                        </button>
                        <div className="text-sm sm:text-base font-semibold text-[#18181B] italic mb-2 font-['Cormorant_Garamond',serif]">
                            "Setiap kabar bahagia layak dirayakan dengan meriah."
                        </div>
                        <p className="text-xs sm:text-sm text-[#71717A] max-w-sm leading-relaxed mb-5">
                            <strong>Invitation by Ragnala</strong> (<span className="font-medium text-[#3F3F46]">invitation.ragnala.com</span>) — platform undangan pernikahan digital multi-template dengan model satu kali bayar (one-time purchase) tanpa langganan bulanan.
                        </p>
                        <div className="text-xs text-[#A1A1AA]">
                            © {new Date().getFullYear()} Invitation by Ragnala. Bagian dari ekosistem{' '}
                            <a href="https://ragnala.com" target="_blank" rel="noopener noreferrer" className="text-[#71717A] font-semibold hover:text-[#18181B] underline decoration-[#EBDCD5]">
                                ragnala.com
                            </a>.
                        </div>
                    </div>

                    {/* Col 2: Layanan & Produk */}
                    <div>
                        <div className="text-xs font-bold uppercase tracking-wider text-[#18181B] mb-4">Layanan</div>
                        <ul className="space-y-2.5 text-sm text-[#71717A]">
                            <li><button type="button" onClick={() => navigate('/template')} className="hover:text-[#18181B] border-0 bg-transparent p-0 cursor-pointer text-left">Katalog Template</button></li>
                            <li><button type="button" onClick={() => navigate('/layanan/undangan-fisik')} className="hover:text-[#18181B] border-0 bg-transparent p-0 cursor-pointer text-left">Undangan Fisik (Coming Soon)</button></li>
                            <li><button type="button" onClick={() => navigate('/harga')} className="hover:text-[#18181B] border-0 bg-transparent p-0 cursor-pointer text-left">Asistensi Tamu & RSVP</button></li>
                            <li><button type="button" onClick={() => navigate('/#studio-kreasi')} className="hover:text-[#18181B] border-0 bg-transparent p-0 cursor-pointer text-left">Studio Kreasi Sandbox</button></li>
                        </ul>
                    </div>

                    {/* Col 3: Lini Ekosistem Ragnala */}
                    <div>
                        <div className="text-xs font-bold uppercase tracking-wider text-[#18181B] mb-4">Lini Ragnala</div>
                        <ul className="space-y-2.5 text-sm text-[#71717A]">
                            <li>
                                <a href="https://ragnala.com" target="_blank" rel="noopener noreferrer" className="hover:text-[#18181B] inline-flex items-center gap-1.5">
                                    <span>Ragnala Hub</span>
                                    <ExternalLink className="w-3 h-3 opacity-60" />
                                </a>
                            </li>
                            <li>
                                <a href="https://invitation.ragnala.com" target="_blank" rel="noopener noreferrer" className="text-[#059669] font-semibold hover:text-[#065F46] inline-flex items-center gap-1.5">
                                    <span>Invitation by Ragnala</span>
                                    <span className="text-[0.6rem] font-bold uppercase px-1.5 py-0.5 rounded-full bg-[#E1F8F0] text-[#065F46]">Aktif</span>
                                </a>
                            </li>
                            <li>
                                <a href="https://photobooth.ragnala.com" target="_blank" rel="noopener noreferrer" className="hover:text-[#18181B] inline-flex items-center gap-1.5">
                                    <span>Photobooth by Ragnala</span>
                                    <ExternalLink className="w-3 h-3 opacity-60" />
                                </a>
                            </li>
                            <li>
                                <a href="https://tech.ragnala.com" target="_blank" rel="noopener noreferrer" className="hover:text-[#18181B] inline-flex items-center gap-1.5">
                                    <span>Tech by Ragnala</span>
                                    <ExternalLink className="w-3 h-3 opacity-60" />
                                </a>
                            </li>
                        </ul>
                    </div>

                    {/* Col 4: Perusahaan & Bantuan */}
                    <div>
                        <div className="text-xs font-bold uppercase tracking-wider text-[#18181B] mb-4">Perusahaan</div>
                        <ul className="space-y-2.5 text-sm text-[#71717A]">
                            <li><button type="button" onClick={() => navigate('/tentang')} className="hover:text-[#18181B] border-0 bg-transparent p-0 cursor-pointer text-left">Tentang Kami</button></li>
                            <li><button type="button" onClick={() => navigate('/harga')} className="hover:text-[#18181B] border-0 bg-transparent p-0 cursor-pointer text-left">Daftar Harga & Paket</button></li>
                            <li><a href="https://wa.me/6281234567890?text=Halo%20Tim%20Ragnala%2C%20saya%20ingin%20konsultasi..." target="_blank" rel="noopener noreferrer" className="hover:text-[#18181B]">Konsultasi WhatsApp</a></li>
                            <li><a href="/login" className="hover:text-[#18181B]">Masuk Dashboard</a></li>
                        </ul>
                    </div>

                </div>
            </div>

            {/* Giant Oversized Typographic Watermark (CoreShift Style) */}
            <div className="relative w-full flex justify-center pointer-events-none select-none overflow-hidden -mb-6 sm:-mb-10">
                <div className="text-[11vw] sm:text-[10.5vw] font-black tracking-tighter text-transparent bg-clip-text bg-gradient-to-t from-[#F87171]/20 via-[#059669]/10 to-transparent blur-[1.5px] leading-none whitespace-nowrap">
                    RagnalaInvitation
                </div>
            </div>
        </footer>
    );
}

/* ══════════════════════════════════════════════════════════════════ */
/* ── VIEW 1: BERANDA / HOME PAGE ─────────────────────────────────── */
/* ══════════════════════════════════════════════════════════════════ */
function HomePage({ navigate }) {
    const [activeTemplateIdx, setActiveTemplateIdx] = useState(0);
    const [activeTestimonialIdx, setActiveTestimonialIdx] = useState(0);
    const [guestName, setGuestName] = useState('Bpk. Budi Santoso & Rekan');
    const [guestCategory, setGuestCategory] = useState('VIP');
    const [copiedLink, setCopiedLink] = useState(false);
    const [copiedBank, setCopiedBank] = useState(false);
    const [copiedAddress, setCopiedAddress] = useState(false);
    const [isPlayingMusic, setIsPlayingMusic] = useState(false);
    const [activeDashboardTab, setActiveDashboardTab] = useState('guests');
    const [wishPinned, setWishPinned] = useState(true);
    const [selectedSong, setSelectedSong] = useState('Banda Neira — Sampai Jadi Debu');
    const [pbPreviewMode, setPbPreviewMode] = useState('strip');
    const [pbPreviewFilter, setPbPreviewFilter] = useState('royal_gold');
    const [sectionToggles, setSectionToggles] = useState({
        cover: true,
        couple: true,
        event: true,
        story: true,
        gallery: true,
        gift: true,
        guest: true,
        wishes: true
    });

    const handleCopyLink = () => {
        const url = `https://invitation.ragnala.com/demo/asmaraloka?to=${encodeURIComponent(guestName)}`;
        navigator.clipboard.writeText(url);
        setCopiedLink(true);
        setTimeout(() => setCopiedLink(false), 2500);
    };

    const handleCopyBank = () => {
        navigator.clipboard.writeText('1234567890');
        setCopiedBank(true);
        setTimeout(() => setCopiedBank(false), 2500);
    };

    const handleCopyAddress = () => {
        navigator.clipboard.writeText('Jl. Kemang Raya No. 45, Mampang Prapatan, Jakarta Selatan 12730 (Penerima: Clarissa Putri / 0812-3456-7890)');
        setCopiedAddress(true);
        setTimeout(() => setCopiedAddress(false), 2500);
    };

    return (
        <div>
            {/* ── HERO SECTION: 3D DEPTH ORBIT FROM REACT BITS ─────── */}
            <section className="relative px-4 sm:px-8 pt-6 sm:pt-10 pb-16 sm:pb-24 overflow-hidden">
                <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[750px] h-[550px] bg-gradient-to-tr from-[#FAEDE8]/90 via-[#E1F8F0]/40 to-[#FDECE7]/70 blur-3xl pointer-events-none -z-10 rounded-full" />

                <div className="max-w-5xl mx-auto flex flex-col items-center text-center">
                    
                    {/* React Bits Orbit Images with Ragnala Value Propositions */}
                    <div className="relative w-full max-w-[840px] mb-6 sm:mb-8 overflow-visible">
                        <OrbitImages
                            images={[
                                {
                                    src: '/templates/asmaraloka/bride.jpg',
                                    alt: 'Split-Screen Desktop',
                                    content: (
                                        <div className="w-full h-full bg-gradient-to-br from-white via-[#FCFAF8] to-[#F7EFE9] border-2 border-[#EBDCD5] rounded-full p-1.5 sm:p-2 flex flex-col items-center justify-center text-center shadow-md select-none">
                                            <div className="w-6 h-6 sm:w-7 sm:h-7 rounded-full bg-[#E1F8F0] text-[#059669] flex items-center justify-center mb-0.5">
                                                <Smartphone className="w-3.5 h-3.5 sm:w-4 sm:h-4" />
                                            </div>
                                            <span className="text-[0.58rem] sm:text-[0.62rem] font-black text-[#18181B] leading-tight">Split-Screen</span>
                                            <span className="text-[0.5rem] sm:text-[0.52rem] font-bold text-[#059669]">Desktop Pro</span>
                                        </div>
                                    )
                                },
                                {
                                    src: '/templates/asmaraloka/groom.jpg',
                                    alt: 'Sekali Bayar 365 Hari',
                                    content: (
                                        <div className="w-full h-full bg-gradient-to-br from-white via-[#FCFAF8] to-[#FFF8E7] border-2 border-[#F0D597] rounded-full p-1.5 sm:p-2 flex flex-col items-center justify-center text-center shadow-md select-none">
                                            <div className="w-6 h-6 sm:w-7 sm:h-7 rounded-full bg-[#FEF3C7] text-[#D97706] flex items-center justify-center mb-0.5">
                                                <Wallet className="w-3.5 h-3.5 sm:w-4 sm:h-4" />
                                            </div>
                                            <span className="text-[0.58rem] sm:text-[0.62rem] font-black text-[#18181B] leading-tight">Sekali Bayar</span>
                                            <span className="text-[0.5rem] sm:text-[0.52rem] font-bold text-[#D97706]">365 Hari</span>
                                        </div>
                                    )
                                },
                                {
                                    src: '/templates/nilanjana/bride.jpg',
                                    alt: 'Studio Kreasi',
                                    content: (
                                        <div className="w-full h-full bg-gradient-to-br from-white via-[#FCFAF8] to-[#FEF2EE] border-2 border-[#FBCFE8] rounded-full p-1.5 sm:p-2 flex flex-col items-center justify-center text-center shadow-md select-none">
                                            <div className="w-6 h-6 sm:w-7 sm:h-7 rounded-full bg-[#FCE7F3] text-[#BE123C] flex items-center justify-center mb-0.5">
                                                <Sparkles className="w-3.5 h-3.5 sm:w-4 sm:h-4" />
                                            </div>
                                            <span className="text-[0.58rem] sm:text-[0.62rem] font-black text-[#18181B] leading-tight">Studio Kreasi</span>
                                            <span className="text-[0.5rem] sm:text-[0.52rem] font-bold text-[#BE123C]">Live Sandbox</span>
                                        </div>
                                    )
                                },
                                {
                                    src: '/templates/renjana/groom.jpg',
                                    alt: 'WhatsApp Blast',
                                    content: (
                                        <div className="w-full h-full bg-gradient-to-br from-white via-[#FCFAF8] to-[#ECFDF5] border-2 border-[#A7F3D0] rounded-full p-1.5 sm:p-2 flex flex-col items-center justify-center text-center shadow-md select-none">
                                            <div className="w-6 h-6 sm:w-7 sm:h-7 rounded-full bg-[#D1FAE5] text-[#059669] flex items-center justify-center mb-0.5">
                                                <MessageCircle className="w-3.5 h-3.5 sm:w-4 sm:h-4" />
                                            </div>
                                            <span className="text-[0.58rem] sm:text-[0.62rem] font-black text-[#18181B] leading-tight">WhatsApp</span>
                                            <span className="text-[0.5rem] sm:text-[0.52rem] font-bold text-[#059669]">Blast Otomatis</span>
                                        </div>
                                    )
                                },
                                {
                                    src: '/templates/arunika/bride.jpg',
                                    alt: 'Amplop Digital QRIS',
                                    content: (
                                        <div className="w-full h-full bg-gradient-to-br from-white via-[#FCFAF8] to-[#F5F3FF] border-2 border-[#DDD6FE] rounded-full p-1.5 sm:p-2 flex flex-col items-center justify-center text-center shadow-md select-none">
                                            <div className="w-6 h-6 sm:w-7 sm:h-7 rounded-full bg-[#EDE9FE] text-[#7C3AED] flex items-center justify-center mb-0.5">
                                                <QrCode className="w-3.5 h-3.5 sm:w-4 sm:h-4" />
                                            </div>
                                            <span className="text-[0.58rem] sm:text-[0.62rem] font-black text-[#18181B] leading-tight">Amplop QRIS</span>
                                            <span className="text-[0.5rem] sm:text-[0.52rem] font-bold text-[#7C3AED]">0% Potongan</span>
                                        </div>
                                    )
                                },
                                {
                                    src: '/templates/gitasmara/bride.jpg',
                                    alt: 'RSVP Real-time',
                                    content: (
                                        <div className="w-full h-full bg-gradient-to-br from-white via-[#FCFAF8] to-[#FFF1F2] border-2 border-[#FECDD3] rounded-full p-1.5 sm:p-2 flex flex-col items-center justify-center text-center shadow-md select-none">
                                            <div className="w-6 h-6 sm:w-7 sm:h-7 rounded-full bg-[#FFE4E6] text-[#E11D48] flex items-center justify-center mb-0.5">
                                                <Users className="w-3.5 h-3.5 sm:w-4 sm:h-4" />
                                            </div>
                                            <span className="text-[0.58rem] sm:text-[0.62rem] font-black text-[#18181B] leading-tight">RSVP Tamu</span>
                                            <span className="text-[0.5rem] sm:text-[0.52rem] font-bold text-[#E11D48]">Live Real-time</span>
                                        </div>
                                    )
                                },
                                {
                                    src: '/templates/nilanjana/groom.jpg',
                                    alt: 'Multi-Acara Maps',
                                    content: (
                                        <div className="w-full h-full bg-gradient-to-br from-white via-[#FCFAF8] to-[#F0F9FF] border-2 border-[#BAE6FD] rounded-full p-1.5 sm:p-2 flex flex-col items-center justify-center text-center shadow-md select-none">
                                            <div className="w-6 h-6 sm:w-7 sm:h-7 rounded-full bg-[#E0F2FE] text-[#0284C7] flex items-center justify-center mb-0.5">
                                                <MapPin className="w-3.5 h-3.5 sm:w-4 sm:h-4" />
                                            </div>
                                            <span className="text-[0.58rem] sm:text-[0.62rem] font-black text-[#18181B] leading-tight">Multi Acara</span>
                                            <span className="text-[0.5rem] sm:text-[0.52rem] font-bold text-[#0284C7]">Navigasi Maps</span>
                                        </div>
                                    )
                                },
                                {
                                    src: '/templates/asmaraloka/gallery-1.jpg',
                                    alt: '100% Bebas Iklan',
                                    content: (
                                        <div className="w-full h-full bg-gradient-to-br from-white via-[#FCFAF8] to-[#FAF5FF] border-2 border-[#E9D5FF] rounded-full p-1.5 sm:p-2 flex flex-col items-center justify-center text-center shadow-md select-none">
                                            <div className="w-6 h-6 sm:w-7 sm:h-7 rounded-full bg-[#F3E8FF] text-[#9333EA] flex items-center justify-center mb-0.5">
                                                <ShieldCheck className="w-3.5 h-3.5 sm:w-4 sm:h-4" />
                                            </div>
                                            <span className="text-[0.58rem] sm:text-[0.62rem] font-black text-[#18181B] leading-tight">Bebas Iklan</span>
                                            <span className="text-[0.5rem] sm:text-[0.52rem] font-bold text-[#9333EA]">100% Sakral</span>
                                        </div>
                                    )
                                },
                            ]}
                            shape="ellipse"
                            baseWidth={860}
                            radiusX={390}
                            radiusY={115}
                            rotation={-6}
                            duration={32}
                            itemSize={78}
                            itemRadius={39}
                            shadow={0.35}
                            depth={0.7}
                            showPath={true}
                            pathColor="rgba(223, 172, 66, 0.28)"
                            pathDash={5}
                            pathWidth={1.8}
                            draggable={true}
                            clickToFront={true}
                            centerContent={
                                <div className="relative z-10 flex flex-col items-center">
                                    <div className="w-20 h-20 sm:w-24 sm:h-24 rounded-[26px] bg-gradient-to-tr from-[#9E691A] via-[#DFAC42] to-[#FFF5C2] p-[2.5px] shadow-[0_16px_40px_rgba(223,172,66,0.38)] flex items-center justify-center">
                                        <div className="w-full h-full bg-white rounded-[23px] flex items-center justify-center p-3">
                                            <img 
                                                src="/images/branding/ragnala-symbol-gold.svg" 
                                                alt="Ragnala Gold Foil Symbol" 
                                                className="w-12 h-12 sm:w-14 sm:h-14 object-contain filter drop-shadow-[0_4px_10px_rgba(223,172,66,0.3)]" 
                                            />
                                        </div>
                                    </div>
                                    <div className="mt-2.5 px-3 py-1 bg-white/95 backdrop-blur-md rounded-full border border-[#EBDCD5] shadow-sm flex items-center gap-1.5">
                                        <span className="w-2 h-2 rounded-full bg-[#059669] animate-pulse" />
                                        <span className="text-[0.68rem] font-bold text-[#18181B] tracking-wide uppercase">Ragnala Suite 2.0</span>
                                    </div>
                                </div>
                            }
                        />
                    </div>

                    {/* Brand Kicker Badge (Tagline tidak diulang di sini) */}
                    <div className="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#FEF2EE] border border-[#FDECE7] text-[#991B1B] text-xs font-semibold tracking-wide mb-5">
                        <Sparkles className="w-3.5 h-3.5 text-[#F87171]" />
                        <span className="font-bold">Invitation by Ragnala</span>
                        <span className="text-[#DFAC42]">•</span>
                        <span>{LANDING_SETTINGS.hero_kicker}</span>
                    </div>

                    {/* Main Headline — Tagline Resmi Keluar Sekali secara Megah */}
                    <h1 className="text-3xl sm:text-5xl lg:text-6xl font-black text-[#18181B] tracking-tight leading-[1.12] mb-6 max-w-4xl">
                        Setiap Kabar Bahagia Layak{' '}
                        <span className="bg-gradient-to-r from-[#DFAC42] via-[#F87171] to-[#059669] bg-clip-text text-transparent">
                            Dirayakan dengan Meriah.
                        </span>
                    </h1>

                    <p className="text-base sm:text-lg text-[#71717A] max-w-2xl leading-relaxed mb-9">
                        Platform undangan digital multi-template berkelas dengan format Split-Screen Desktop, Studio Kreasi live, serta Wedding Photobooth interaktif. Bisa buat sendiri di dashboard atau pesan terima jadi lewat Admin!
                    </p>

                    {/* Hero CTAs (Buat Sendiri vs Pesan Terima Jadi) */}
                    <div className="flex flex-col sm:flex-row flex-wrap items-center justify-center gap-3.5 w-full sm:w-auto">
                        <a href="/register" className="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 bg-[#059669] hover:bg-[#065F46] text-white font-semibold text-[0.95rem] px-7 py-4 rounded-full shadow-[0_6px_20px_rgba(5,150,105,0.3)] hover:shadow-[0_8px_26px_rgba(5,150,105,0.4)] transition-all">
                            <span>Buat Sendiri (DIY)</span>
                            <ArrowRight className="w-4 h-4" />
                        </a>
                        <a href={buildConciergeWaUrl()} target="_blank" rel="noopener noreferrer" className="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-[#FEF2EE] hover:bg-[#FDECE7] text-[#991B1B] font-semibold text-[0.95rem] px-7 py-4 rounded-full border border-[#FECACA] transition-all">
                            <MessageCircle className="w-4 h-4 text-[#F87171]" />
                            <span>Pesan Terima Jadi (WA)</span>
                        </a>
                        <a href="#template" className="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-[#FAF8F7] hover:bg-[#F3ECE9] text-[#18181B] font-semibold text-[0.95rem] px-7 py-4 rounded-full border border-[#EBDCD5] transition-all">
                            <Eye className="w-4 h-4 text-[#71717A]" />
                            <span>Lihat Template</span>
                        </a>
                    </div>

                    {/* Trust Badges */}
                    <div className="mt-12 flex flex-wrap items-center justify-center gap-6 sm:gap-10 text-xs sm:text-sm text-[#71717A]">
                        <div className="flex items-center gap-2">
                            <CheckCircle2 className="w-4 h-4 text-[#059669]" />
                            <span>Sekali Bayar, Aktif 1 Tahun Penuh</span>
                        </div>
                        <div className="flex items-center gap-2">
                            <CheckCircle2 className="w-4 h-4 text-[#059669]" />
                            <span>Bebas Biaya Langganan Bulanan</span>
                        </div>
                        <div className="flex items-center gap-2">
                            <CheckCircle2 className="w-4 h-4 text-[#059669]" />
                            <span>Split-Screen Desktop & Mobile Ready</span>
                        </div>
                        <div className="flex items-center gap-2">
                            <CheckCircle2 className="w-4 h-4 text-[#059669]" />
                            <span>Wedding Photobooth & 5 Filter Foto</span>
                        </div>
                    </div>

                </div>
            </section>

            {/* ── PARALLAX FLOATING CARDS & STUDIO KREASI ────────────────────── */}
            <section id="studio-kreasi" className="scroll-mt-28 py-16 sm:py-24 px-4 sm:px-8 bg-[#FAF8F7] border-y border-[#F0EBE8] relative overflow-hidden">
                <div className="max-w-6xl mx-auto flex flex-col items-center">
                    <div className="relative w-full min-h-[460px] sm:min-h-[500px] flex items-center justify-center">
                        
                        {/* Left Floating Cards Column */}
                        <div className="hidden lg:flex flex-col gap-5 absolute left-0 top-1/2 -translate-y-1/2 w-[240px] pointer-events-none">
                            <motion.div 
                                animate={{ y: [0, -10, 0] }}
                                transition={{ repeat: Infinity, duration: 5, ease: "easeInOut" }}
                                className="bg-white border border-[#F0EBE8] rounded-2xl p-3 shadow-md flex items-center gap-3">
                                <img src="/templates/asmaraloka/groom.jpg" alt="Mempelai Pria" className="w-12 h-12 rounded-xl object-cover" />
                                <div>
                                    <div className="text-[0.82rem] font-bold text-[#18181B]">Arya Bagaskara</div>
                                    <div className="text-[0.7rem] text-[#71717A]">Mempelai Pria</div>
                                </div>
                            </motion.div>

                            <motion.div 
                                animate={{ y: [0, 12, 0] }}
                                transition={{ repeat: Infinity, duration: 6, ease: "easeInOut", delay: 0.5 }}
                                className="bg-white border border-[#F0EBE8] rounded-2xl p-3 shadow-md">
                                <div className="text-[0.68rem] uppercase font-bold text-[#991B1B] tracking-wider mb-1">Tamu Kehormatan</div>
                                <div className="text-[0.85rem] font-bold text-[#18181B]">Bpk. Joko Widodo</div>
                                <div className="text-[0.72rem] text-[#71717A] mt-1">"Selamat berbahagia untuk kedua mempelai..."</div>
                            </motion.div>

                            <motion.div 
                                animate={{ y: [0, -8, 0] }}
                                transition={{ repeat: Infinity, duration: 5.5, ease: "easeInOut", delay: 1 }}
                                className="bg-white border border-[#F0EBE8] rounded-2xl p-2.5 shadow-md flex items-center gap-2">
                                <div className="w-8 h-8 rounded-lg bg-[#E1F8F0] text-[#065F46] flex items-center justify-center font-bold text-xs">RSVP</div>
                                <span className="text-[0.78rem] font-semibold text-[#18181B]">3 Tamu Konfirmasi Hadir</span>
                            </motion.div>
                        </div>

                        {/* Center Editorial Callout Card */}
                        <div className="relative z-20 max-w-md w-full bg-white border border-[#F0EBE8] rounded-3xl p-8 sm:p-10 shadow-[0_20px_50px_rgba(0,0,0,0.06)] text-center flex flex-col items-center">
                            <div className="w-14 h-14 rounded-2xl bg-[#E1F8F0] text-[#065F46] flex items-center justify-center mb-5 shadow-sm">
                                <Palette className="w-7 h-7" />
                            </div>

                            <div className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FEF2EE] text-[#991B1B] text-xs font-semibold mb-3">
                                <Sparkles className="w-3 h-3 text-[#F87171]" />
                                <span>Live Interactive Sandbox</span>
                            </div>

                            <h2 className="text-2xl sm:text-3xl font-extrabold text-[#18181B] tracking-tight mb-3">
                                Studio Kreasi Interaktif
                            </h2>

                            <p className="text-sm text-[#71717A] leading-relaxed mb-7">
                                Uji coba langsung mengubah nama panggilan, nama orang tua, foto pengantin, dan nama tamu kehormatan secara real-time di browser tanpa perlu mendaftar.
                            </p>

                            <a href="/demo/asmaraloka?to=Bpk.+Budi+Santoso" target="_blank" rel="noopener noreferrer"
                               className="inline-flex items-center gap-2 bg-[#059669] hover:bg-[#065F46] text-white font-semibold text-sm px-6 py-3.5 rounded-full shadow-[0_4px_14px_rgba(5,150,105,0.25)] transition-all">
                                <Sparkles className="w-4 h-4" />
                                <span>Buka Studio Kreasi Sekarang</span>
                            </a>
                        </div>

                        {/* Right Floating Cards Column */}
                        <div className="hidden lg:flex flex-col gap-5 absolute right-0 top-1/2 -translate-y-1/2 w-[240px] pointer-events-none">
                            <motion.div 
                                animate={{ y: [0, 10, 0] }}
                                transition={{ repeat: Infinity, duration: 4.8, ease: "easeInOut" }}
                                className="bg-white border border-[#F0EBE8] rounded-2xl p-3 shadow-md flex items-center gap-3">
                                <img src="/templates/asmaraloka/bride.jpg" alt="Mempelai Wanita" className="w-12 h-12 rounded-xl object-cover" />
                                <div>
                                    <div className="text-[0.82rem] font-bold text-[#18181B]">Clarissa Putri</div>
                                    <div className="text-[0.7rem] text-[#71717A]">Mempelai Wanita</div>
                                </div>
                            </motion.div>

                            <motion.div 
                                animate={{ y: [0, -12, 0] }}
                                transition={{ repeat: Infinity, duration: 5.2, ease: "easeInOut", delay: 0.7 }}
                                className="bg-white border border-[#F0EBE8] rounded-2xl p-3 shadow-md">
                                <div className="flex items-center justify-between text-xs font-semibold mb-1">
                                    <span className="text-[#18181B]">Amplop Bank BCA</span>
                                    <span className="text-[#059669]">Terkonfirmasi</span>
                                </div>
                                <div className="font-mono text-[0.85rem] font-bold text-[#18181B]">1234 •••• 901</div>
                                <div className="text-[0.7rem] text-[#71717A] mt-0.5">a.n. Arya Bagaskara</div>
                            </motion.div>

                            <motion.div 
                                animate={{ y: [0, 8, 0] }}
                                transition={{ repeat: Infinity, duration: 6.2, ease: "easeInOut", delay: 0.3 }}
                                className="bg-white border border-[#F0EBE8] rounded-2xl p-2.5 shadow-md flex items-center gap-2">
                                <div className="w-8 h-8 rounded-lg bg-[#FEF3C7] text-[#D97706] flex items-center justify-center">
                                    <Music className="w-4 h-4" />
                                </div>
                                <span className="text-[0.78rem] font-semibold text-[#18181B]">Gending Sriwedari (Auto-play)</span>
                            </motion.div>
                        </div>

                    </div>
                </div>
            </section>

            {/* ── FITUR DASHBOARD LENGKAP: PUSAT KENDALI PENGANTIN ───────────── */}
            <section id="fitur" className="scroll-mt-28 py-20 sm:py-28 px-4 sm:px-8 bg-[#FAF8F7]/60 border-y border-[#F0EBE8]">
                <div className="max-w-6xl mx-auto">
                    
                    {/* Header */}
                    <div className="text-center max-w-3xl mx-auto mb-14">
                        <span className="text-xs font-bold uppercase tracking-wider text-[#059669] bg-[#E1F8F0] px-4 py-1.5 rounded-full mb-3.5 inline-block">
                            Eksplorasi Fitur Dashboard Ragnala
                        </span>
                        <h2 className="text-3xl sm:text-5xl font-black text-[#18181B] tracking-tight mb-4">
                            Pusat Kendali Pengantin:{' '}
                            <span className="bg-gradient-to-r from-[#DFAC42] via-[#F87171] to-[#059669] bg-clip-text text-transparent">
                                Lengkap, Rapi & Elegan
                            </span>
                        </h2>
                        <p className="text-[#71717A] text-base sm:text-lg leading-relaxed">
                            Bukan sekadar template visual. Setiap undangan didukung sistem dashboard terpadu untuk mengelola seluruh aspek pernikahan: dari personalisasi nama tamu WhatsApp, buku doa restu real-time, hingga amplop QRIS instan.
                        </p>
                    </div>

                    {/* Interactive Module Tabs Bar */}
                    <div className="flex items-center gap-2 overflow-x-auto pb-4 mb-8 scrollbar-none justify-start lg:justify-center">
                        {[
                            { id: 'guests', label: 'Buku Tamu WhatsApp', icon: Users, badge: 'Otomatis' },
                            { id: 'wishes', label: 'Buku Doa & RSVP', icon: MessageSquare, badge: 'Real-time' },
                            { id: 'gifts', label: 'Tanda Kasih (QRIS)', icon: Gift, badge: 'Multi-Bank' },
                            { id: 'events', label: 'Jadwal & Maps', icon: Calendar, badge: 'GPS Ready' },
                            { id: 'couples', label: 'Profil Mempelai', icon: Heart, badge: 'Editorial' },
                            { id: 'stories', label: 'Cerita Cinta', icon: BookOpen, badge: 'Romantis' },
                            { id: 'galleries', label: 'Galeri & Video', icon: Image, badge: 'HD Lightbox' },
                            { id: 'photobooth', label: 'Wedding Photobooth', icon: Camera, badge: 'Unggulan' },
                            { id: 'basic', label: 'Pengaturan & Audio', icon: Settings2, badge: '1-Klik' },
                        ].map((tab) => {
                            const IconComponent = tab.icon;
                            const isActive = activeDashboardTab === tab.id;
                            return (
                                <button
                                    key={tab.id}
                                    type="button"
                                    onClick={() => setActiveDashboardTab(tab.id)}
                                    className={`inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl text-xs sm:text-sm font-semibold transition-all whitespace-nowrap cursor-pointer border ${
                                        isActive
                                            ? 'bg-[#059669] text-white border-[#059669] shadow-[0_4px_16px_rgba(5,150,105,0.28)] scale-[1.02]'
                                            : 'bg-white text-[#52525B] hover:text-[#18181B] border-[#EBDCD5] hover:bg-[#FAF8F7]'
                                    }`}>
                                    <IconComponent className={`w-4 h-4 ${isActive ? 'text-white' : 'text-[#71717A]'}`} />
                                    <span>{tab.label}</span>
                                    <span className={`text-[0.62rem] font-bold px-1.5 py-0.5 rounded-full ${
                                        isActive ? 'bg-white/20 text-white' : 'bg-[#E1F8F0] text-[#065F46]'
                                    }`}>
                                        {tab.badge}
                                    </span>
                                </button>
                            );
                        })}
                    </div>

                    {/* Interactive Active Module Showcase Card */}
                    <div className="bg-white rounded-[32px] border border-[#EBDCD5] shadow-[0_20px_60px_rgba(220,140,130,0.12)] p-6 sm:p-10 transition-all">
                        
                        {/* TAB 1: GUESTS & WHATSAPP BLAST */}
                        {activeDashboardTab === 'guests' && (
                            <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                                <div className="lg:col-span-5 flex flex-col justify-between">
                                    <div>
                                        <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#E1F8F0] text-[#065F46] text-xs font-bold mb-3">
                                            <Users className="w-3.5 h-3.5" />
                                            <span>MODUL 01 • MANAJEMEN TAMU & BLAST WHATSAPP</span>
                                        </div>
                                        <h3 className="text-2xl sm:text-3xl font-black text-[#18181B] tracking-tight mb-3">
                                            Personalisasi Nama Tamu & Kirim WhatsApp Tanpa Batas
                                        </h3>
                                        <p className="text-sm text-[#71717A] leading-relaxed mb-6">
                                            Tamu merasa sangat dihormati saat namanya tercantum jelas di sampul undangan. Cukup ketik nama atau impor daftar tamu, sistem kami otomatis menghasilkan link personal dan format pesan santun siap kirim.
                                        </p>
                                    </div>
                                    <ul className="space-y-2.5 text-xs sm:text-sm text-[#3F3F46]">
                                        <li className="flex items-center gap-2">
                                            <CheckCircle2 className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                            <span><strong>Link Personalisasi:</strong> Parameter rapi <code>?to=Nama+Tamu</code> otomatis tampil di cover virtual.</span>
                                        </li>
                                        <li className="flex items-center gap-2">
                                            <CheckCircle2 className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                            <span><strong>Kategori Tamu:</strong> Pisahkan Tamu VIP, Keluarga, Teman Kantor, dan Sahabat.</span>
                                        </li>
                                        <li className="flex items-center gap-2">
                                            <CheckCircle2 className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                            <span><strong>QR Code Check-in Resepsi:</strong> Presensi cepat di meja penerima tamu tanpa antrean.</span>
                                        </li>
                                    </ul>
                                </div>

                                <div className="lg:col-span-7 bg-[#FAF8F7] border border-[#EBDCD5] rounded-3xl p-5 sm:p-7">
                                    <div className="flex items-center justify-between border-b border-[#EBDCD5] pb-3 mb-4">
                                        <div className="text-xs font-bold uppercase tracking-wider text-[#18181B] flex items-center gap-2">
                                            <MessageCircle className="w-4 h-4 text-[#059669]" />
                                            <span>Simulator Generator Undangan WhatsApp</span>
                                        </div>
                                        <span className="text-[0.68rem] bg-[#E1F8F0] text-[#065F46] font-bold px-2 py-0.5 rounded-full">
                                            Live Demo
                                        </span>
                                    </div>

                                    <div className="space-y-4">
                                        <div>
                                            <label className="block text-xs font-bold text-[#52525B] mb-1.5">
                                                Nama Tamu Undangan:
                                            </label>
                                            <input 
                                                type="text" 
                                                value={guestName}
                                                onChange={(e) => setGuestName(e.target.value)}
                                                placeholder="Contoh: Bpk. Budi Santoso & Keluarga"
                                                className="w-full text-sm bg-white border border-[#EBDCD5] rounded-xl px-4 py-2.5 text-[#18181B] font-semibold outline-none focus:border-[#059669] focus:ring-2 focus:ring-[#059669]/20"
                                            />
                                        </div>

                                        <div className="bg-white border border-[#EBDCD5] rounded-2xl p-4">
                                            <div className="text-[0.7rem] uppercase font-bold text-[#71717A] mb-1">Tautan Personalisasi Tamu:</div>
                                            <div className="font-mono text-xs text-[#059669] font-bold break-all bg-[#FAF8F7] p-2.5 rounded-lg border border-[#EBDCD5]">
                                                https://invitation.ragnala.com/u/arya-clarissa?to={encodeURIComponent(guestName || 'Tamu')}
                                            </div>
                                        </div>

                                        <div className="bg-[#EBF7EE] border border-[#C6EBD0] rounded-2xl p-4 text-xs text-[#1E3A2F] leading-relaxed">
                                            <div className="font-bold mb-1 flex items-center gap-1.5 text-[#065F46]">
                                                <Sparkles className="w-3.5 h-3.5" />
                                                <span>Pratinjau Pesan WhatsApp Otomatis:</span>
                                            </div>
                                            <p className="italic">
                                                "Kepada Yth. {guestName || 'Bapak/Ibu/Saudara/i'},\nTanpa mengurangi rasa hormat, perkenankan kami mengundang Anda untuk hadir pada pernikahan kami: Arya & Clarissa.\n\nDetail undangan dapat dibuka melalui tautan:\nhttps://invitation.ragnala.com/u/arya-clarissa?to={encodeURIComponent(guestName || 'Tamu')}\n\nMerupakan suatu kehormatan atas kehadiran dan doa restu Anda."
                                            </p>
                                        </div>

                                        <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                                            <button 
                                                type="button" 
                                                onClick={handleCopyLink}
                                                className="py-3 px-4 rounded-xl bg-white border border-[#EBDCD5] text-xs font-bold text-[#18181B] hover:bg-[#FAF8F7] flex items-center justify-center gap-2 transition-all">
                                                {copiedLink ? <Check className="w-4 h-4 text-[#059669]" /> : <Copy className="w-4 h-4 text-[#71717A]" />}
                                                <span>{copiedLink ? 'Link Tersalin!' : 'Salin Tautan Personal'}</span>
                                            </button>

                                            <a 
                                                href={`https://wa.me/?text=${encodeURIComponent(`Kepada Yth. ${guestName || 'Bapak/Ibu/Saudara/i'},\nTanpa mengurangi rasa hormat, perkenankan kami mengundang Anda pada pernikahan kami:\nhttps://invitation.ragnala.com/u/arya-clarissa?to=${encodeURIComponent(guestName || 'Tamu')}`)}`}
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                className="py-3 px-4 rounded-xl bg-[#059669] hover:bg-[#065F46] text-white text-xs font-bold flex items-center justify-center gap-2 transition-all shadow-[0_4px_14px_rgba(5,150,105,0.25)]">
                                                <Share2 className="w-4 h-4" />
                                                <span>Uji Kirim WhatsApp</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        )}

                        {/* TAB 2: WISHES & RSVP */}
                        {activeDashboardTab === 'wishes' && (
                            <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                                <div className="lg:col-span-5 flex flex-col justify-between">
                                    <div>
                                        <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#E1F8F0] text-[#065F46] text-xs font-bold mb-3">
                                            <MessageSquare className="w-3.5 h-3.5" />
                                            <span>MODUL 02 • BUKU DOA RESTU & RSVP REAL-TIME</span>
                                        </div>
                                        <h3 className="text-2xl sm:text-3xl font-black text-[#18181B] tracking-tight mb-3">
                                            Rekapitulasi Kehadiran & Doa Restu Tanpa Spreadsheet
                                        </h3>
                                        <p className="text-sm text-[#71717A] leading-relaxed mb-6">
                                            Tamu dapat langsung mengonfirmasi kehadiran (Hadir, Ragu-ragu, atau Berhalangan) dan menuliskan doa restu. Dashboard Ragnala menyajikan grafik persentase serta fitur Pin Doa Terfavorit.
                                        </p>
                                    </div>
                                    <ul className="space-y-2.5 text-xs sm:text-sm text-[#3F3F46]">
                                        <li className="flex items-center gap-2">
                                            <CheckCircle2 className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                            <span><strong>Hitung Akurat:</strong> Ketahui persis jumlah porsi katering berdasarkan konfirmasi tamu.</span>
                                        </li>
                                        <li className="flex items-center gap-2">
                                            <CheckCircle2 className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                            <span><strong>Pin Doa Favorit:</strong> Sematkan ucapan orang tua atau sahabat terdekat di bagian paling atas.</span>
                                        </li>
                                        <li className="flex items-center gap-2">
                                            <CheckCircle2 className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                            <span><strong>Anti-Spam & Moderasi:</strong> Kontrol penuh untuk menghapus atau menyembunyikan komentar.</span>
                                        </li>
                                    </ul>
                                </div>

                                <div className="lg:col-span-7 bg-[#FAF8F7] border border-[#EBDCD5] rounded-3xl p-5 sm:p-7">
                                    {/* RSVP Meter Stats */}
                                    <div className="bg-white border border-[#EBDCD5] rounded-2xl p-4 shadow-sm mb-5">
                                        <div className="flex justify-between items-center text-xs font-bold mb-2">
                                            <span className="text-[#065F46] flex items-center gap-1.5">
                                                <UserCheck className="w-4 h-4" />
                                                <span>Tingkat Konfirmasi Kehadiran: 94%</span>
                                            </span>
                                            <span className="text-[#71717A]">453 / 482 Responden</span>
                                        </div>
                                        <div className="w-full bg-[#E1F8F0] h-3 rounded-full overflow-hidden flex">
                                            <div className="bg-[#059669] h-full" style={{ width: '94%' }} />
                                        </div>
                                        <div className="mt-3 grid grid-cols-3 gap-2 text-center text-xs">
                                            <div className="bg-[#FAF8F7] p-2 rounded-xl border border-[#EBDCD5]">
                                                <div className="font-black text-[#059669] text-sm">453</div>
                                                <div className="text-[0.68rem] text-[#71717A]">Pasti Hadir</div>
                                            </div>
                                            <div className="bg-[#FAF8F7] p-2 rounded-xl border border-[#EBDCD5]">
                                                <div className="font-black text-[#D97706] text-sm">18</div>
                                                <div className="text-[0.68rem] text-[#71717A]">Masih Ragu</div>
                                            </div>
                                            <div className="bg-[#FAF8F7] p-2 rounded-xl border border-[#EBDCD5]">
                                                <div className="font-black text-[#BE123C] text-sm">29</div>
                                                <div className="text-[0.68rem] text-[#71717A]">Berhalangan</div>
                                            </div>
                                        </div>
                                    </div>

                                    {/* Interactive Wish Stream */}
                                    <div className="space-y-3">
                                        <div className="flex items-center justify-between text-xs font-bold text-[#18181B] px-1">
                                            <span>Buku Doa Tamu (Interaktif)</span>
                                            <button 
                                                type="button" 
                                                onClick={() => setWishPinned(!wishPinned)}
                                                className="text-[0.7rem] text-[#059669] hover:underline flex items-center gap-1 cursor-pointer">
                                                <Pin className="w-3 h-3" />
                                                <span>{wishPinned ? 'Lepas Sematan' : 'Sematkan Ucapan Teratas'}</span>
                                            </button>
                                        </div>

                                        <div className={`p-4 rounded-2xl border transition-all ${
                                            wishPinned ? 'bg-[#FEF9EE] border-[#F59E0B]/40 shadow-sm' : 'bg-white border-[#EBDCD5]'
                                        }`}>
                                            <div className="flex items-center justify-between mb-2">
                                                <div className="flex items-center gap-2">
                                                    <div className="w-7 h-7 rounded-full bg-[#059669] text-white flex items-center justify-center text-xs font-bold">B</div>
                                                    <div>
                                                        <div className="text-xs font-bold text-[#18181B]">dr. Budi Santoso, Sp.PD</div>
                                                        <div className="text-[0.65rem] text-[#71717A]">VIP • 10 menit yang lalu</div>
                                                    </div>
                                                </div>
                                                <div className="flex items-center gap-1.5">
                                                    <span className="text-[0.65rem] bg-[#E1F8F0] text-[#065F46] font-bold px-2 py-0.5 rounded-full">✓ Hadir (2 Tamu)</span>
                                                    {wishPinned && <span className="text-[0.65rem] bg-[#FEF3C7] text-[#B45309] font-bold px-2 py-0.5 rounded-full flex items-center gap-1"><Pin className="w-2.5 h-2.5" /> Disematkan</span>}
                                                </div>
                                            </div>
                                            <p className="text-xs text-[#3F3F46] leading-relaxed">
                                                "Selamat menempuh hidup baru Arya & Clarissa! Semoga selalu dilimpahkan cinta, rezeki melimpah, dan menjadi keluarga sakinah mawaddah warahmah."
                                            </p>
                                        </div>

                                        <div className="p-4 rounded-2xl bg-white border border-[#EBDCD5]">
                                            <div className="flex items-center justify-between mb-2">
                                                <div className="flex items-center gap-2">
                                                    <div className="w-7 h-7 rounded-full bg-[#BE123C] text-white flex items-center justify-center text-xs font-bold">S</div>
                                                    <div>
                                                        <div className="text-xs font-bold text-[#18181B]">Siti Rahmawati, S.E.</div>
                                                        <div className="text-[0.65rem] text-[#71717A]">Keluarga • 35 menit yang lalu</div>
                                                    </div>
                                                </div>
                                                <span className="text-[0.65rem] bg-[#E1F8F0] text-[#065F46] font-bold px-2 py-0.5 rounded-full">✓ Hadir (1 Tamu)</span>
                                            </div>
                                            <p className="text-xs text-[#3F3F46] leading-relaxed">
                                                "MasyaAllah anggun sekali undangannya, tata letak majalah editorialnya sangat berkelas. Lancar berkah sampai hari-H yaa cantik!"
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        )}

                        {/* TAB 3: GIFTS & QRIS */}
                        {activeDashboardTab === 'gifts' && (
                            <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                                <div className="lg:col-span-5 flex flex-col justify-between">
                                    <div>
                                        <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#E1F8F0] text-[#065F46] text-xs font-bold mb-3">
                                            <Gift className="w-3.5 h-3.5" />
                                            <span>MODUL 03 • TANDA KASIH & AMPLOP DIGITAL</span>
                                        </div>
                                        <h3 className="text-2xl sm:text-3xl font-black text-[#18181B] tracking-tight mb-3">
                                            Transfer Multi-Rekening, QRIS & Alamat Kirim Kado
                                        </h3>
                                        <p className="text-sm text-[#71717A] leading-relaxed mb-6">
                                            Memberi kemudahan dan kenyamanan bagi tamu yang ingin mengirimkan kado pernikahan secara digital tanpa biaya perantara. Dilengkapi tombol 1-klik salin nomor rekening agar tamu tidak salah ketik.
                                        </p>
                                    </div>
                                    <ul className="space-y-2.5 text-xs sm:text-sm text-[#3F3F46]">
                                        <li className="flex items-center gap-2">
                                            <CheckCircle2 className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                            <span><strong>Dukungan Multi-Bank:</strong> BCA, Mandiri, BRI, BNI, BSI, Bank Jago, dll.</span>
                                        </li>
                                        <li className="flex items-center gap-2">
                                            <CheckCircle2 className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                            <span><strong>QRIS Instan:</strong> Upload QRIS resmi pengantin, tamu tinggal scan dengan e-wallet apa saja.</span>
                                        </li>
                                        <li className="flex items-center gap-2">
                                            <CheckCircle2 className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                            <span><strong>Alamat Kado Fisik:</strong> Lengkap dengan nomor penerima dan tombol salin alamat paket kurir.</span>
                                        </li>
                                    </ul>
                                </div>

                                <div className="lg:col-span-7 bg-[#FAF8F7] border border-[#EBDCD5] rounded-3xl p-5 sm:p-7 space-y-4">
                                    <div className="text-xs font-bold uppercase tracking-wider text-[#18181B] flex items-center gap-2 mb-2">
                                        <CreditCard className="w-4 h-4 text-[#059669]" />
                                        <span>Kartu Rekening Bank & QRIS Pengantin</span>
                                    </div>

                                    {/* Bank Card BCA */}
                                    <div className="bg-white border border-[#EBDCD5] rounded-2xl p-4 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                                        <div className="flex items-center gap-3">
                                            <div className="w-10 h-10 rounded-xl bg-[#00529C] text-white flex items-center justify-center font-bold text-xs">
                                                BCA
                                            </div>
                                            <div>
                                                <div className="text-xs font-bold text-[#18181B]">Bank Central Asia (BCA)</div>
                                                <div className="font-mono text-sm font-black text-[#18181B] tracking-wider">1234 5678 901</div>
                                                <div className="text-[0.7rem] text-[#71717A]">a.n. Arya Bagaskara</div>
                                            </div>
                                        </div>
                                        <button 
                                            type="button" 
                                            onClick={handleCopyBank}
                                            className="px-4 py-2 bg-[#FAF8F7] hover:bg-[#F3ECE9] rounded-xl text-xs font-bold text-[#18181B] border border-[#EBDCD5] flex items-center gap-1.5 transition-all w-full sm:w-auto justify-center cursor-pointer">
                                            {copiedBank ? <Check className="w-3.5 h-3.5 text-[#059669]" /> : <Copy className="w-3.5 h-3.5 text-[#71717A]" />}
                                            <span>{copiedBank ? 'Tersalin!' : 'Salin Rekening'}</span>
                                        </button>
                                    </div>

                                    {/* Bank Card Mandiri */}
                                    <div className="bg-white border border-[#EBDCD5] rounded-2xl p-4 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                                        <div className="flex items-center gap-3">
                                            <div className="w-10 h-10 rounded-xl bg-[#003868] text-[#F39200] flex items-center justify-center font-bold text-[0.7rem]">
                                                MANDIRI
                                            </div>
                                            <div>
                                                <div className="text-xs font-bold text-[#18181B]">Bank Mandiri</div>
                                                <div className="font-mono text-sm font-black text-[#18181B] tracking-wider">9876 5432 109</div>
                                                <div className="text-[0.7rem] text-[#71717A]">a.n. Clarissa Putri</div>
                                            </div>
                                        </div>
                                        <button 
                                            type="button" 
                                            onClick={handleCopyBank}
                                            className="px-4 py-2 bg-[#FAF8F7] hover:bg-[#F3ECE9] rounded-xl text-xs font-bold text-[#18181B] border border-[#EBDCD5] flex items-center gap-1.5 transition-all w-full sm:w-auto justify-center cursor-pointer">
                                            <Copy className="w-3.5 h-3.5 text-[#71717A]" />
                                            <span>Salin Rekening</span>
                                        </button>
                                    </div>

                                    {/* Kado Fisik Address */}
                                    <div className="bg-white border border-[#EBDCD5] rounded-2xl p-4 shadow-sm">
                                        <div className="flex items-center justify-between mb-2">
                                            <span className="text-xs font-bold text-[#18181B] flex items-center gap-1.5">
                                                <Gift className="w-3.5 h-3.5 text-[#BE123C]" />
                                                <span>Pengiriman Kado Fisik (Paket Kurir)</span>
                                            </span>
                                            <span className="text-[0.68rem] bg-[#FEF2EE] text-[#BE123C] font-bold px-2 py-0.5 rounded-full">Kediaman Mempelai</span>
                                        </div>
                                        <p className="text-xs text-[#52525B] leading-relaxed mb-3">
                                            Jl. Kemang Raya No. 45, Mampang Prapatan, Jakarta Selatan 12730<br/>
                                            (Penerima: Clarissa Putri / 0812-3456-7890)
                                        </p>
                                        <button 
                                            type="button" 
                                            onClick={handleCopyAddress}
                                            className="w-full py-2 bg-[#FAF8F7] hover:bg-[#F3ECE9] rounded-xl text-xs font-bold text-[#18181B] border border-[#EBDCD5] flex items-center justify-center gap-1.5 transition-all cursor-pointer">
                                            {copiedAddress ? <Check className="w-3.5 h-3.5 text-[#059669]" /> : <Copy className="w-3.5 h-3.5 text-[#71717A]" />}
                                            <span>{copiedAddress ? 'Alamat Tersalin ke Clipboard!' : 'Salin Alamat Kirim Kado'}</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        )}

                        {/* TAB 4: EVENTS & MAPS */}
                        {activeDashboardTab === 'events' && (
                            <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                                <div className="lg:col-span-5 flex flex-col justify-between">
                                    <div>
                                        <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#E1F8F0] text-[#065F46] text-xs font-bold mb-3">
                                            <Calendar className="w-3.5 h-3.5" />
                                            <span>MODUL 04 • JADWAL MULTI-ACARA & NAVIGASI LOKASI</span>
                                        </div>
                                        <h3 className="text-2xl sm:text-3xl font-black text-[#18181B] tracking-tight mb-3">
                                            Akad Nikah, Resepsi & Sinkronisasi Google Calendar
                                        </h3>
                                        <p className="text-sm text-[#71717A] leading-relaxed mb-6">
                                            Bebas membuat jadwal untuk beberapa sesi (Akad Nikah, Pemberkatan, Resepsi Siang, Malam, atau Unduh Mantu). Tamu dapat langsung membuka rute Google Maps dan menyimpan agenda ke kalender ponselnya.
                                        </p>
                                    </div>
                                    <ul className="space-y-2.5 text-xs sm:text-sm text-[#3F3F46]">
                                        <li className="flex items-center gap-2">
                                            <CheckCircle2 className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                            <span><strong>Google Maps 1-Klik:</strong> Arahkan tamu langsung ke gerbang venue tanpa tersesat.</span>
                                        </li>
                                        <li className="flex items-center gap-2">
                                            <CheckCircle2 className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                            <span><strong>Tambah ke Google Calendar:</strong> Pengingat otomatis di ponsel Android & iOS tamu.</span>
                                        </li>
                                        <li className="flex items-center gap-2">
                                            <CheckCircle2 className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                            <span><strong>Hitung Mundur Hari-H:</strong> Jam dan detik bergerak akurat sesuai zona waktu (WIB/WITA/WIT).</span>
                                        </li>
                                    </ul>
                                </div>

                                <div className="lg:col-span-7 bg-[#FAF8F7] border border-[#EBDCD5] rounded-3xl p-5 sm:p-7 space-y-4">
                                    {/* Event 1 */}
                                    <div className="bg-white border border-[#EBDCD5] rounded-2xl p-5 shadow-sm">
                                        <div className="flex items-center justify-between mb-3">
                                            <span className="text-xs font-extrabold uppercase tracking-wider text-[#991B1B] bg-[#FEF2EE] px-3 py-1 rounded-full">
                                                Sesi 1 • Akad Nikah Sakral
                                            </span>
                                            <span className="text-xs font-semibold text-[#71717A]">Zona WIB</span>
                                        </div>
                                        <div className="text-base font-bold text-[#18181B] mb-1">Masjid Agung Jawa Tengah</div>
                                        <p className="text-xs text-[#71717A] mb-4">Sabtu, 12 Oktober 2024 • Pukul 08:00 - 10:00 WIB</p>
                                        <div className="flex flex-wrap gap-2">
                                            <a href="https://maps.google.com" target="_blank" rel="noopener noreferrer" className="px-3 py-2 rounded-xl bg-[#FAF8F7] hover:bg-[#F3ECE9] text-xs font-bold text-[#18181B] border border-[#EBDCD5] flex items-center gap-1.5 transition-all">
                                                <MapPin className="w-3.5 h-3.5 text-[#DC2626]" />
                                                <span>Buka Google Maps</span>
                                            </a>
                                            <a href="https://calendar.google.com" target="_blank" rel="noopener noreferrer" className="px-3 py-2 rounded-xl bg-[#FAF8F7] hover:bg-[#F3ECE9] text-xs font-bold text-[#18181B] border border-[#EBDCD5] flex items-center gap-1.5 transition-all">
                                                <Calendar className="w-3.5 h-3.5 text-[#059669]" />
                                                <span>Simpan ke Kalender</span>
                                            </a>
                                        </div>
                                    </div>

                                    {/* Event 2 */}
                                    <div className="bg-white border border-[#EBDCD5] rounded-2xl p-5 shadow-sm">
                                        <div className="flex items-center justify-between mb-3">
                                            <span className="text-xs font-extrabold uppercase tracking-wider text-[#065F46] bg-[#E1F8F0] px-3 py-1 rounded-full">
                                                Sesi 2 • Resepsi Pernikahan Agung
                                            </span>
                                            <span className="text-xs font-semibold text-[#71717A]">Zona WIB</span>
                                        </div>
                                        <div className="text-base font-bold text-[#18181B] mb-1">Grand Ballroom Plataran Borobudur</div>
                                        <p className="text-xs text-[#71717A] mb-4">Sabtu, 12 Oktober 2024 • Pukul 11:00 - 14:00 WIB</p>
                                        <div className="flex flex-wrap gap-2">
                                            <a href="https://maps.google.com" target="_blank" rel="noopener noreferrer" className="px-3 py-2 rounded-xl bg-[#FAF8F7] hover:bg-[#F3ECE9] text-xs font-bold text-[#18181B] border border-[#EBDCD5] flex items-center gap-1.5 transition-all">
                                                <MapPin className="w-3.5 h-3.5 text-[#DC2626]" />
                                                <span>Buka Google Maps</span>
                                            </a>
                                            <a href="https://calendar.google.com" target="_blank" rel="noopener noreferrer" className="px-3 py-2 rounded-xl bg-[#FAF8F7] hover:bg-[#F3ECE9] text-xs font-bold text-[#18181B] border border-[#EBDCD5] flex items-center gap-1.5 transition-all">
                                                <Calendar className="w-3.5 h-3.5 text-[#059669]" />
                                                <span>Simpan ke Kalender</span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        )}

                        {/* TAB 5: COUPLES PROFILE */}
                        {activeDashboardTab === 'couples' && (
                            <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                                <div className="lg:col-span-5 flex flex-col justify-between">
                                    <div>
                                        <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#E1F8F0] text-[#065F46] text-xs font-bold mb-3">
                                            <Heart className="w-3.5 h-3.5" />
                                            <span>MODUL 05 • PROFIL MEMPELAI & SILSILAH</span>
                                        </div>
                                        <h3 className="text-2xl sm:text-3xl font-black text-[#18181B] tracking-tight mb-3">
                                            Perkenalan Mempelai & Penghormatan Keluarga
                                        </h3>
                                        <p className="text-sm text-[#71717A] leading-relaxed mb-6">
                                            Tampilkan identitas kedua mempelai secara terhormat. Lengkap dengan nama lengkap beserta gelar, urutan putra/putri dalam keluarga, nama kedua orang tua tercinta, dan akun media sosial.
                                        </p>
                                    </div>
                                    <ul className="space-y-2.5 text-xs sm:text-sm text-[#3F3F46]">
                                        <li className="flex items-center gap-2">
                                            <CheckCircle2 className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                            <span><strong>Foto Avatar HD:</strong> Upload foto individu pria & wanita dengan frame ornamen tematik.</span>
                                        </li>
                                        <li className="flex items-center gap-2">
                                            <CheckCircle2 className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                            <span><strong>Penulisan Formal:</strong> Format nama ayah dan ibu tertata rapi sesuai kaidah adat nusantara.</span>
                                        </li>
                                    </ul>
                                </div>

                                <div className="lg:col-span-7 bg-[#FAF8F7] border border-[#EBDCD5] rounded-3xl p-5 sm:p-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    {/* Groom Card */}
                                    <div className="bg-white border border-[#EBDCD5] rounded-2xl p-5 shadow-sm text-center flex flex-col items-center">
                                        <img src="/templates/asmaraloka/groom.jpg" alt="Mempelai Pria" className="w-20 h-20 rounded-2xl object-cover mb-3 shadow-md border-2 border-white" />
                                        <span className="text-[0.68rem] uppercase font-bold text-[#059669] bg-[#E1F8F0] px-2.5 py-0.5 rounded-full mb-1">Mempelai Pria</span>
                                        <div className="text-sm font-bold text-[#18181B]">dr. Arya Bagaskara, Sp.A</div>
                                        <p className="text-xs text-[#71717A] mt-2 leading-relaxed">
                                            Putra pertama dari pasangan<br/>
                                            <strong>Bpk. Ir. Hendro Prabowo</strong><br/>
                                            & <strong>Ibu Dra. Siti Wahyuni</strong>
                                        </p>
                                    </div>

                                    {/* Bride Card */}
                                    <div className="bg-white border border-[#EBDCD5] rounded-2xl p-5 shadow-sm text-center flex flex-col items-center">
                                        <img src="/templates/asmaraloka/bride.jpg" alt="Mempelai Wanita" className="w-20 h-20 rounded-2xl object-cover mb-3 shadow-md border-2 border-white" />
                                        <span className="text-[0.68rem] uppercase font-bold text-[#BE123C] bg-[#FEF2EE] px-2.5 py-0.5 rounded-full mb-1">Mempelai Wanita</span>
                                        <div className="text-sm font-bold text-[#18181B]">Clarissa Putri, B.Com, M.Sc</div>
                                        <p className="text-xs text-[#71717A] mt-2 leading-relaxed">
                                            Putri bungsu dari pasangan<br/>
                                            <strong>Bpk. H. Rahmat Santoso</strong><br/>
                                            & <strong>Ibu Hj. Nurul Hidayati</strong>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        )}

                        {/* TAB 6: STORIES (TIMELINE) */}
                        {activeDashboardTab === 'stories' && (
                            <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                                <div className="lg:col-span-5 flex flex-col justify-between">
                                    <div>
                                        <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#E1F8F0] text-[#065F46] text-xs font-bold mb-3">
                                            <BookOpen className="w-3.5 h-3.5" />
                                            <span>MODUL 06 • KISAH PERJALANAN CINTA (LOVE STORY)</span>
                                        </div>
                                        <h3 className="text-2xl sm:text-3xl font-black text-[#18181B] tracking-tight mb-3">
                                            Abadikan Babak Indah Menuju Ikrar Pelaminan
                                        </h3>
                                        <p className="text-sm text-[#71717A] leading-relaxed mb-6">
                                            Bagikan kisah bagaimana takdir mempertemukan Anda berdua. Rangkai momen demi momen dalam timeline romantis yang membuat tamu semakin tersentuh dan merayakan cinta Anda.
                                        </p>
                                    </div>
                                    <ul className="space-y-2.5 text-xs sm:text-sm text-[#3F3F46]">
                                        <li className="flex items-center gap-2">
                                            <CheckCircle2 className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                            <span><strong>Episode Fleksibel:</strong> Tambah babak pertemuan, masa pendekatan, lamaran, hingga hari-H.</span>
                                        </li>
                                        <li className="flex items-center gap-2">
                                            <CheckCircle2 className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                            <span><strong>Foto Cerita:</strong> Sertakan foto dokumentasi asli di setiap episode perjalanan cinta.</span>
                                        </li>
                                    </ul>
                                </div>

                                <div className="lg:col-span-7 bg-[#FAF8F7] border border-[#EBDCD5] rounded-3xl p-5 sm:p-7 space-y-3">
                                    <div className="bg-white border border-[#EBDCD5] rounded-2xl p-4 shadow-sm flex items-start gap-3">
                                        <div className="w-10 h-10 rounded-xl bg-[#E1F8F0] text-[#065F46] font-bold text-xs flex items-center justify-center flex-shrink-0">
                                            2021
                                        </div>
                                        <div>
                                            <div className="text-xs font-bold text-[#18181B]">Babak 1: Pertemuan Pertama yang Hangat</div>
                                            <p className="text-xs text-[#71717A] mt-1 leading-relaxed">
                                                Dipertemukan saat program relawan medis di Yogyakarta. Sebuah percakapan sederhana di sore hari menjadi awal dari segalanya.
                                            </p>
                                        </div>
                                    </div>

                                    <div className="bg-white border border-[#EBDCD5] rounded-2xl p-4 shadow-sm flex items-start gap-3">
                                        <div className="w-10 h-10 rounded-xl bg-[#FEF3C7] text-[#B45309] font-bold text-xs flex items-center justify-center flex-shrink-0">
                                            2023
                                        </div>
                                        <div>
                                            <div className="text-xs font-bold text-[#18181B]">Babak 2: Momen Lamaran Penuh Haru</div>
                                            <p className="text-xs text-[#71717A] mt-1 leading-relaxed">
                                                Di hadapan keluarga besar kedua belah pihak, sebuah cincin tersemat sebagai janji tulus untuk melangkah bersama seumur hidup.
                                            </p>
                                        </div>
                                    </div>

                                    <div className="bg-white border border-[#EBDCD5] rounded-2xl p-4 shadow-sm flex items-start gap-3">
                                        <div className="w-10 h-10 rounded-xl bg-[#FEF2EE] text-[#BE123C] font-bold text-xs flex items-center justify-center flex-shrink-0">
                                            2024
                                        </div>
                                        <div>
                                            <div className="text-xs font-bold text-[#18181B]">Babak 3: Menuju Pelaminan Bahagia</div>
                                            <p className="text-xs text-[#71717A] mt-1 leading-relaxed">
                                                Hari ini kami siap mengikat ikrar suci, memohon restu dari seluruh orang terkasih untuk mengarungi bahtera rumah tangga.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        )}

                        {/* TAB 7: GALLERIES & VIDEO */}
                        {activeDashboardTab === 'galleries' && (
                            <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                                <div className="lg:col-span-5 flex flex-col justify-between">
                                    <div>
                                        <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#E1F8F0] text-[#065F46] text-xs font-bold mb-3">
                                            <Image className="w-3.5 h-3.5" />
                                            <span>MODUL 07 • GALERI FOTO PREWEDDING & VIDEO TEASER</span>
                                        </div>
                                        <h3 className="text-2xl sm:text-3xl font-black text-[#18181B] tracking-tight mb-3">
                                            Album Prewedding HD Masonry & Teaser Sinematik
                                        </h3>
                                        <p className="text-sm text-[#71717A] leading-relaxed mb-6">
                                            Unggah karya foto prewedding terbaikmu tanpa kompresi buram. Tamu dapat memperbesar foto dengan lightbox fullscreen yang mulus di perangkat ponsel maupun layar desktop.
                                        </p>
                                    </div>
                                    <ul className="space-y-2.5 text-xs sm:text-sm text-[#3F3F46]">
                                        <li className="flex items-center gap-2">
                                            <CheckCircle2 className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                            <span><strong>Video YouTube Teaser:</strong> Sematkan video prewedding sinematik beresolusi 4K.</span>
                                        </li>
                                        <li className="flex items-center gap-2">
                                            <CheckCircle2 className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                            <span><strong>Pemuatan Secepat Kilat:</strong> Dioptimalkan dengan teknologi WebP otomatis agar irit kuota tamu.</span>
                                        </li>
                                    </ul>
                                </div>

                                <div className="lg:col-span-7 bg-[#FAF8F7] border border-[#EBDCD5] rounded-3xl p-5 sm:p-7">
                                    <div className="grid grid-cols-2 gap-3 mb-3">
                                        <img src="/templates/asmaraloka/gallery-1.jpg" alt="Prewedding 1" className="w-full h-32 rounded-xl object-cover shadow-sm hover:scale-[1.02] transition-transform" />
                                        <img src="/templates/nilanjana/gallery-1.jpg" alt="Prewedding 2" className="w-full h-32 rounded-xl object-cover shadow-sm hover:scale-[1.02] transition-transform" />
                                    </div>
                                    <div className="bg-white border border-[#EBDCD5] rounded-2xl p-4 flex items-center justify-between">
                                        <div className="flex items-center gap-3">
                                            <div className="w-10 h-10 rounded-xl bg-[#FEF2EE] text-[#BE123C] flex items-center justify-center font-bold">
                                                <Play className="w-4 h-4 fill-current ml-0.5" />
                                            </div>
                                            <div>
                                                <div className="text-xs font-bold text-[#18181B]">Teaser Video Prewedding Sinematik (4K)</div>
                                                <div className="text-[0.7rem] text-[#71717A]">YouTube Embed • Durasi 01:45 Menit</div>
                                            </div>
                                        </div>
                                        <span className="text-[0.68rem] bg-[#E1F8F0] text-[#065F46] font-bold px-2.5 py-1 rounded-full">
                                            Aktif di Undangan
                                        </span>
                                    </div>
                                </div>
                            </div>
                        )}

                        {/* TAB 7B: WEDDING PHOTOBOOTH INTERAKTIF */}
                        {activeDashboardTab === 'photobooth' && (
                            <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                                <div className="lg:col-span-5 flex flex-col justify-between">
                                    <div>
                                        <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#FEF2EE] text-[#991B1B] text-xs font-bold mb-3">
                                            <Camera className="w-3.5 h-3.5" />
                                            <span>MODUL 08 • WEDDING PHOTOBOOTH &amp; FILTER FOTO</span>
                                        </div>
                                        <h3 className="text-2xl sm:text-3xl font-black text-[#18181B] tracking-tight mb-3">
                                            Tamu Bisa Foto &amp; Photostrip Langsung di Undangan
                                        </h3>
                                        <p className="text-sm text-[#71717A] leading-relaxed mb-6">
                                            Tingkatkan keseruan tamu undangan dengan fitur Photobooth virtual bawaan. Tamu dapat berfoto langsung dari kamera HP atau mengunggah foto dari galeri dengan 5 filter estetik dan bingkai bertema pernikahan Anda, lalu simpan sebagai PNG siap share ke IG Story.
                                        </p>
                                    </div>
                                    <ul className="space-y-2.5 text-xs sm:text-sm text-[#3F3F46] mb-6">
                                        <li className="flex items-center gap-2">
                                            <CheckCircle2 className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                            <span><strong>2 Format Populer:</strong> Mode <em>Photostrip (3 Pose)</em> dengan timer 3-2-1 dan <em>Single Frame (4:5)</em>.</span>
                                        </li>
                                        <li className="flex items-center gap-2">
                                            <CheckCircle2 className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                            <span><strong>5 Filter Warna &amp; Nama Otomatis:</strong> Original, Royal Gold, Vintage Film, Classic B&amp;W, dan Soft Cream.</span>
                                        </li>
                                        <li className="flex items-center gap-2">
                                            <CheckCircle2 className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                            <span><strong>Kontrol On/Off &amp; Ringan 100% Client-Side:</strong> Pengantin bebas aktifkan/matikan dari dashboard tanpa membebani server.</span>
                                        </li>
                                    </ul>
                                    <a
                                        href="/demo/asmaraloka?to=Bpk.+Budi+Santoso"
                                        className="inline-flex items-center justify-center gap-2 px-5 py-3 rounded-full bg-[#059669] hover:bg-[#065F46] text-white text-xs sm:text-sm font-bold shadow-[0_6px_18px_rgba(5,150,105,0.28)] transition-all w-fit">
                                        <Camera className="w-4 h-4" />
                                        <span>Coba Photobooth di Demo Asmaraloka</span>
                                        <ArrowUpRight className="w-4 h-4" />
                                    </a>
                                </div>

                                <div className="lg:col-span-7 bg-[#FAF8F7] border border-[#EBDCD5] rounded-3xl p-5 sm:p-7">
                                    <div className="flex flex-wrap items-center justify-between gap-2 border-b border-[#EBDCD5] pb-3 mb-4">
                                        <div className="text-xs font-bold uppercase tracking-wider text-[#18181B] flex items-center gap-2">
                                            <Sparkles className="w-4 h-4 text-[#D97706]" />
                                            <span>Simulator Hasil Wedding Photobooth</span>
                                        </div>
                                        <div className="inline-flex bg-white border border-[#EBDCD5] rounded-xl p-1 gap-1">
                                            <button
                                                type="button"
                                                onClick={() => setPbPreviewMode('strip')}
                                                className={`px-3 py-1 rounded-lg text-[0.7rem] font-bold transition-all cursor-pointer ${
                                                    pbPreviewMode === 'strip' ? 'bg-[#059669] text-white' : 'text-[#52525B]'
                                                }`}>
                                                Photostrip 3-Pose
                                            </button>
                                            <button
                                                type="button"
                                                onClick={() => setPbPreviewMode('single')}
                                                className={`px-3 py-1 rounded-lg text-[0.7rem] font-bold transition-all cursor-pointer ${
                                                    pbPreviewMode === 'single' ? 'bg-[#059669] text-white' : 'text-[#52525B]'
                                                }`}>
                                                Single Frame
                                            </button>
                                        </div>
                                    </div>

                                    <div className="flex flex-col sm:flex-row items-center gap-6">
                                        <div className="bg-[#56583c] border-2 border-[#d8c29d] rounded-2xl p-3.5 shadow-lg w-48 flex-shrink-0 text-center">
                                            <div className="text-[0.55rem] uppercase tracking-[0.18em] text-[#e8d4ad] font-semibold">The Wedding Of</div>
                                            <div className="text-sm font-serif font-bold text-[#fff8ec] mb-2">Kaesang &amp; Erina</div>
                                            {pbPreviewMode === 'strip' ? (
                                                <div className="space-y-1.5">
                                                    {['/templates/asmaraloka/gallery-2.jpg', '/templates/asmaraloka/gallery-3.jpg', '/templates/asmaraloka/gallery-4.jpg'].map((src, i) => (
                                                        <img
                                                            key={i}
                                                            src={src}
                                                            alt={`Pose ${i + 1}`}
                                                            className="w-full h-16 object-cover rounded-lg border border-[#d8c29d]/60 transition-all"
                                                            style={{
                                                                filter: pbPreviewFilter === 'royal_gold'
                                                                    ? 'sepia(0.28) saturate(1.24) contrast(1.06)'
                                                                    : pbPreviewFilter === 'classic_bw'
                                                                        ? 'grayscale(1) contrast(1.18)'
                                                                        : pbPreviewFilter === 'vintage_film'
                                                                            ? 'sepia(0.36) contrast(0.94) saturate(0.84)'
                                                                            : 'none',
                                                            }}
                                                        />
                                                    ))}
                                                </div>
                                            ) : (
                                                <img
                                                    src="/templates/asmaraloka/gallery-1.jpg"
                                                    alt="Single Frame"
                                                    className="w-full h-44 object-cover rounded-xl border border-[#d8c29d]/60 transition-all"
                                                    style={{
                                                        filter: pbPreviewFilter === 'royal_gold'
                                                            ? 'sepia(0.28) saturate(1.24) contrast(1.06)'
                                                            : pbPreviewFilter === 'classic_bw'
                                                                ? 'grayscale(1) contrast(1.18)'
                                                                : pbPreviewFilter === 'vintage_film'
                                                                    ? 'sepia(0.36) contrast(0.94) saturate(0.84)'
                                                                    : 'none',
                                                    }}
                                                />
                                            )}
                                            <div className="mt-2.5 inline-block px-2.5 py-0.5 rounded-full bg-white/15 text-[0.52rem] tracking-widest uppercase font-bold text-[#f5e6c8]">
                                                ✦ Invitation by Ragnala
                                            </div>
                                        </div>

                                        <div className="flex-1 space-y-3 w-full">
                                            <div className="text-xs font-bold text-[#18181B]">Pilih Filter Warna Live:</div>
                                            <div className="flex flex-wrap gap-2">
                                                {[
                                                    { key: 'original', label: 'Original', color: '#f3efe6' },
                                                    { key: 'royal_gold', label: 'Royal Gold', color: '#e5b963' },
                                                    { key: 'vintage_film', label: 'Vintage Film', color: '#c59b76' },
                                                    { key: 'classic_bw', label: 'Classic B&W', color: '#27272A' },
                                                ].map((f) => (
                                                    <button
                                                        key={f.key}
                                                        type="button"
                                                        onClick={() => setPbPreviewFilter(f.key)}
                                                        className={`inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold border cursor-pointer transition-all ${
                                                            pbPreviewFilter === f.key
                                                                ? 'bg-[#059669] text-white border-[#059669]'
                                                                : 'bg-white text-[#3F3F46] border-[#EBDCD5] hover:bg-[#FAF8F7]'
                                                        }`}>
                                                        <span className="w-2.5 h-2.5 rounded-full border border-black/15" style={{ background: f.color }} />
                                                        <span>{f.label}</span>
                                                    </button>
                                                ))}
                                            </div>
                                            <div className="bg-white border border-[#EBDCD5] rounded-2xl p-3.5 text-xs text-[#52525B] leading-relaxed">
                                                Tersedia di seluruh template eksklusif Ragnala dengan pilihan tema bingkai serasi, kamera depan/belakang, dan fallback unggah foto galeri untuk browser WhatsApp/IG.
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        )}

                        {/* TAB 8: BASIC & AUDIO MP3 */}
                        {activeDashboardTab === 'basic' && (
                            <div className="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                                <div className="lg:col-span-5 flex flex-col justify-between">
                                    <div>
                                        <div className="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#E1F8F0] text-[#065F46] text-xs font-bold mb-3">
                                            <Settings2 className="w-3.5 h-3.5" />
                                            <span>MODUL 08 • PENGATURAN UMUM & MUSIK LATAR KENANGAN</span>
                                        </div>
                                        <h3 className="text-2xl sm:text-3xl font-black text-[#18181B] tracking-tight mb-3">
                                            Kustomisasi Tautan, Audio Autoplay & Sakelar Modul
                                        </h3>
                                        <p className="text-sm text-[#71717A] leading-relaxed mb-6">
                                            Pilih URL slug personal Anda, tentukan musik latar kenangan yang menyala anggun saat amplop virtual dibuka, dan atur modul mana saja yang ingin ditampilkan ke tamu.
                                        </p>
                                    </div>
                                    <ul className="space-y-2.5 text-xs sm:text-sm text-[#3F3F46]">
                                        <li className="flex items-center gap-2">
                                            <CheckCircle2 className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                            <span><strong>Slug Eksklusif:</strong> Bebas tentukan nama link <code>invitation.ragnala.com/u/nama-anda</code>.</span>
                                        </li>
                                        <li className="flex items-center gap-2">
                                            <CheckCircle2 className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                            <span><strong>Musik MP3:</strong> Koleksi lagu pernikahan bebas royalti atau unggah file MP3 sendiri.</span>
                                        </li>
                                        <li className="flex items-center gap-2">
                                            <CheckCircle2 className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                            <span><strong>Sakelar On/Off:</strong> Sembunyikan bagian cerita atau galeri hanya dalam 1 klik.</span>
                                        </li>
                                    </ul>
                                </div>

                                <div className="lg:col-span-7 bg-[#FAF8F7] border border-[#EBDCD5] rounded-3xl p-5 sm:p-7 space-y-4">
                                    <div className="bg-white border border-[#EBDCD5] rounded-2xl p-4">
                                        <div className="text-xs font-bold text-[#18181B] mb-2 flex items-center justify-between">
                                            <span>Alamat Link Undangan Digital</span>
                                            <span className="text-[0.68rem] bg-[#E1F8F0] text-[#065F46] font-bold px-2 py-0.5 rounded-full">Tersedia & Aktif</span>
                                        </div>
                                        <div className="flex items-center bg-[#FAF8F7] border border-[#EBDCD5] rounded-xl px-3 py-2 text-xs font-mono">
                                            <span className="text-[#71717A]">https://invitation.ragnala.com/u/</span>
                                            <span className="text-[#059669] font-bold">arya-clarissa</span>
                                        </div>
                                    </div>

                                    <div className="bg-white border border-[#EBDCD5] rounded-2xl p-4">
                                        <div className="text-xs font-bold text-[#18181B] mb-2 flex items-center justify-between">
                                            <span className="flex items-center gap-1.5">
                                                <Volume2 className="w-4 h-4 text-[#059669]" />
                                                <span>Musik Latar Romantis Autoplay</span>
                                            </span>
                                            <span className="text-[0.68rem] text-[#71717A]">Auto-fade saat dibuka</span>
                                        </div>
                                        <div className="flex items-center justify-between bg-[#FAF8F7] p-3 rounded-xl border border-[#EBDCD5]">
                                            <div className="text-xs font-bold text-[#18181B] truncate pr-2">
                                                {selectedSong}
                                            </div>
                                            <button 
                                                type="button" 
                                                onClick={() => setIsPlayingMusic(!isPlayingMusic)}
                                                className="w-8 h-8 rounded-full bg-[#059669] text-white flex items-center justify-center flex-shrink-0 shadow-sm cursor-pointer">
                                                {isPlayingMusic ? <Pause className="w-3.5 h-3.5" /> : <Play className="w-3.5 h-3.5 ml-0.5" />}
                                            </button>
                                        </div>
                                    </div>

                                    {/* Section Toggles Mockup */}
                                    <div className="bg-white border border-[#EBDCD5] rounded-2xl p-4">
                                        <div className="text-xs font-bold text-[#18181B] mb-2.5">
                                            Kontrol Visibilitas Modul Undangan
                                        </div>
                                        <div className="grid grid-cols-2 gap-2 text-xs">
                                            <div className="flex items-center justify-between p-2 rounded-lg bg-[#FAF8F7] border border-[#EBDCD5]">
                                                <span className="text-[#3F3F46]">Amplop Digital</span>
                                                <span className="text-[#059669] font-bold">AKTIF</span>
                                            </div>
                                            <div className="flex items-center justify-between p-2 rounded-lg bg-[#FAF8F7] border border-[#EBDCD5]">
                                                <span className="text-[#3F3F46]">Buku Doa Tamu</span>
                                                <span className="text-[#059669] font-bold">AKTIF</span>
                                            </div>
                                            <div className="flex items-center justify-between p-2 rounded-lg bg-[#FAF8F7] border border-[#EBDCD5]">
                                                <span className="text-[#3F3F46]">Kisah Cinta</span>
                                                <span className="text-[#059669] font-bold">AKTIF</span>
                                            </div>
                                            <div className="flex items-center justify-between p-2 rounded-lg bg-[#FAF8F7] border border-[#EBDCD5]">
                                                <span className="text-[#3F3F46]">Peta Google Maps</span>
                                                <span className="text-[#059669] font-bold">AKTIF</span>
                                            </div>
                                            <div className="flex items-center justify-between p-2 rounded-lg bg-[#FAF8F7] border border-[#EBDCD5] col-span-2">
                                                <span className="text-[#3F3F46]">Wedding Photobooth</span>
                                                <span className="text-[#059669] font-bold">AKTIF</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        )}

                    </div>

                    {/* 4 Pillars of Ragnala Guarantee */}
                    <div className="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                        <div className="bg-white p-5 rounded-2xl border border-[#EBDCD5] shadow-sm flex items-start gap-3.5">
                            <div className="w-9 h-9 rounded-xl bg-[#E1F8F0] text-[#065F46] flex items-center justify-center flex-shrink-0">
                                <ShieldCheck className="w-5 h-5" />
                            </div>
                            <div>
                                <div className="font-bold text-[#18181B] text-xs sm:text-sm">Masa Aktif 365 Hari Penuh</div>
                                <div className="text-xs text-[#71717A] mt-1 leading-relaxed">Model beli 1x tanpa tagihan sewa bulanan. Bebas revisi kapan saja.</div>
                            </div>
                        </div>

                        <div className="bg-white p-5 rounded-2xl border border-[#EBDCD5] shadow-sm flex items-start gap-3.5">
                            <div className="w-9 h-9 rounded-xl bg-[#FEF3C7] text-[#B45309] flex items-center justify-center flex-shrink-0">
                                <Palette className="w-5 h-5" />
                            </div>
                            <div>
                                <div className="font-bold text-[#18181B] text-xs sm:text-sm">Studio Kreasi Sandbox</div>
                                <div className="text-xs text-[#71717A] mt-1 leading-relaxed">Uji coba ubah nama & foto langsung di browser sebelum membayar.</div>
                            </div>
                        </div>

                        <div className="bg-white p-5 rounded-2xl border border-[#EBDCD5] shadow-sm flex items-start gap-3.5">
                            <div className="w-9 h-9 rounded-xl bg-[#FEF2EE] text-[#BE123C] flex items-center justify-center flex-shrink-0">
                                <Smartphone className="w-5 h-5" />
                            </div>
                            <div>
                                <div className="font-bold text-[#18181B] text-xs sm:text-sm">Split-Screen Editorial</div>
                                <div className="text-xs text-[#71717A] mt-1 leading-relaxed">Tampilan majalah mewah di desktop dan sempurna di layar ponsel.</div>
                            </div>
                        </div>

                        <div className="bg-white p-5 rounded-2xl border border-[#EBDCD5] shadow-sm flex items-start gap-3.5">
                            <div className="w-9 h-9 rounded-xl bg-[#F3E8FF] text-[#7E22CE] flex items-center justify-center flex-shrink-0">
                                <Award className="w-5 h-5" />
                            </div>
                            <div>
                                <div className="font-bold text-[#18181B] text-xs sm:text-sm">Tanpa Iklan Mengganggu</div>
                                <div className="text-xs text-[#71717A] mt-1 leading-relaxed">100% fokus pada sakralnya momen pernikahan Anda tanpa banner luar.</div>
                            </div>
                        </div>
                    </div>

                </div>
            </section>

            {/* ── CURVED ARC CAROUSEL: KOLEKSI TEMPLATE ──────────────────────── */}
            <section id="template" className="scroll-mt-28 py-20 sm:py-28 px-4 sm:px-8 bg-[#FAF8F7] border-y border-[#F0EBE8] overflow-hidden">
                <div className="max-w-6xl mx-auto flex flex-col items-center">
                    
                    <div className="text-center max-w-2xl mx-auto mb-14">
                        <span className="text-xs font-bold uppercase tracking-wider text-[#991B1B] bg-[#FEF2EE] px-3.5 py-1.5 rounded-full mb-3 inline-block">
                            Katalog Eksklusif
                        </span>
                        <h2 className="text-3xl sm:text-4xl font-extrabold text-[#18181B] tracking-tight mb-4">
                            Desain Elegan Karya Desainer Profesional
                        </h2>
                        <p className="text-[#71717A] text-base leading-relaxed">
                            Seluruh template mematuhi standar Editorial Split-Screen pada Desktop dan frame responsif yang nyaman digulir di layar smartphone.
                        </p>
                    </div>

                    {/* The Arc Carousel Stage */}
                    <div className="relative w-full max-w-5xl h-[380px] sm:h-[440px] flex items-center justify-center">
                        <div className="relative w-full h-full flex items-center justify-center">
                            {TEMPLATES.map((tmpl, idx) => {
                                const offset = idx - activeTemplateIdx;
                                const isCenter = offset === 0;

                                const rotateDeg = offset * 9;
                                const translateX = offset * 180;
                                const translateY = Math.abs(offset) * 26;
                                const scale = isCenter ? 1.08 : 0.88 - Math.abs(offset) * 0.05;
                                const zIndex = 20 - Math.abs(offset);
                                const opacity = Math.abs(offset) > 2 ? 0.25 : 1;

                                return (
                                    <motion.div
                                        key={tmpl.id}
                                        animate={{
                                            x: translateX,
                                            y: translateY,
                                            rotate: rotateDeg,
                                            scale: scale,
                                            opacity: opacity,
                                        }}
                                        transition={{ type: "spring", stiffness: 280, damping: 26 }}
                                        onClick={() => setActiveTemplateIdx(idx)}
                                        style={{ zIndex }}
                                        className={`absolute w-[240px] sm:w-[280px] bg-white rounded-3xl p-3 border cursor-pointer transition-shadow ${
                                            isCenter 
                                                ? 'shadow-[0_24px_50px_rgba(0,0,0,0.12)] border-[#059669]' 
                                                : 'shadow-md border-[#F0EBE8] hover:shadow-lg'
                                        }`}>
                                        <div className="w-full h-[220px] sm:h-[260px] rounded-2xl overflow-hidden relative">
                                            <img src={tmpl.cover} alt={tmpl.name} className="w-full h-full object-cover" />
                                            <div className="absolute top-3 left-3">
                                                <span className={`text-[0.7rem] font-bold px-2.5 py-1 rounded-full ${tmpl.badgeBg} ${tmpl.badgeText}`}>
                                                    {tmpl.tag}
                                                </span>
                                            </div>
                                        </div>
                                        <div className="p-3 text-center">
                                            <div className="text-base font-bold text-[#18181B]">{tmpl.name}</div>
                                            <div className="text-xs text-[#71717A] mt-0.5">{tmpl.series}</div>
                                        </div>
                                    </motion.div>
                                );
                            })}
                        </div>
                    </div>

                    {/* Active Template Controls */}
                    {(() => {
                        const safeIdx = Math.min(activeTemplateIdx, Math.max(TEMPLATES.length - 1, 0));
                        const currentTpl = TEMPLATES[safeIdx] || TEMPLATES[0];
                        return (
                            <div className="mt-8 text-center max-w-xl mx-auto">
                                <h3 className="text-xl font-bold text-[#18181B] mb-2">
                                    {currentTpl.name} — <span className="text-[#059669]">{currentTpl.tag}</span>
                                </h3>
                                <p className="text-sm text-[#71717A] leading-relaxed mb-6">
                                    {currentTpl.description}
                                </p>
                                <div className="flex flex-wrap items-center justify-center gap-3">
                                    <a 
                                        href={currentTpl.demoUrl} 
                                        target="_blank" 
                                        rel="noopener noreferrer"
                                        className="inline-flex items-center gap-2 bg-[#059669] hover:bg-[#065F46] text-white text-sm font-semibold px-5 py-3 rounded-full shadow-[0_4px_14px_rgba(5,150,105,0.25)] transition-all">
                                        <Eye className="w-4 h-4" />
                                        <span>Live Demo</span>
                                    </a>
                                    <a 
                                        href="/register" 
                                        className="inline-flex items-center gap-2 bg-white hover:bg-[#FAF8F7] text-[#18181B] text-sm font-semibold px-5 py-3 rounded-full border border-[#EBDCD5] shadow-sm transition-all">
                                        <span>Buat Sendiri</span>
                                        <ArrowRight className="w-4 h-4" />
                                    </a>
                                    <a 
                                        href={buildConciergeWaUrl(currentTpl.name)} 
                                        target="_blank" 
                                        rel="noopener noreferrer"
                                        className="inline-flex items-center gap-2 bg-[#FEF2EE] hover:bg-[#FDECE7] text-[#991B1B] text-sm font-semibold px-5 py-3 rounded-full border border-[#FECACA] shadow-sm transition-all">
                                        <MessageCircle className="w-4 h-4 text-[#F87171]" />
                                        <span>Pesan Terima Jadi</span>
                                    </a>
                                </div>
                            </div>
                        );
                    })()}

                    <div className="flex items-center gap-3 mt-8">
                        <button 
                            type="button" 
                            onClick={() => setActiveTemplateIdx((prev) => (prev > 0 ? prev - 1 : TEMPLATES.length - 1))}
                            className="w-10 h-10 rounded-full bg-white border border-[#F0EBE8] text-[#18181B] hover:bg-[#FAF8F7] flex items-center justify-center shadow-sm transition-all"
                            aria-label="Previous">
                            <ChevronLeft className="w-5 h-5" />
                        </button>
                        <div className="flex gap-1.5">
                            {TEMPLATES.map((_, i) => (
                                <button 
                                    key={i} 
                                    onClick={() => setActiveTemplateIdx(i)}
                                    className={`w-2 h-2 rounded-full transition-all ${activeTemplateIdx === i ? 'w-6 bg-[#059669]' : 'bg-[#EBDCD5]'}`}
                                    aria-label={`Slide ${i + 1}`}
                                />
                            ))}
                        </div>
                        <button 
                            type="button" 
                            onClick={() => setActiveTemplateIdx((prev) => (prev < TEMPLATES.length - 1 ? prev + 1 : 0))}
                            className="w-10 h-10 rounded-full bg-white border border-[#F0EBE8] text-[#18181B] hover:bg-[#FAF8F7] flex items-center justify-center shadow-sm transition-all"
                            aria-label="Next">
                            <ChevronRight className="w-5 h-5" />
                        </button>
                    </div>

                    <div className="mt-10 text-center">
                        <button
                            type="button"
                            onClick={() => navigate('/template')}
                            className="inline-flex items-center gap-2.5 bg-white hover:bg-[#FAF8F7] text-[#059669] hover:text-[#065F46] font-bold text-sm px-6 py-3 rounded-full border border-[#A7F3D0] shadow-sm hover:shadow transition-all group">
                            <span>Jelajahi Semua Desain di Halaman Katalog Template</span>
                            <ArrowRight className="w-4 h-4 transform group-hover:translate-x-1 transition-transform" />
                        </button>
                    </div>

                </div>
            </section>

            {/* ── KATA MEREKA / WORDS OF APPRECIATION (CoreShift Exact 11-13s) ── */}
            <section id="testimoni" className="scroll-mt-28 py-20 sm:py-28 px-4 sm:px-8 relative overflow-hidden bg-white">
                <div className="max-w-6xl mx-auto flex flex-col items-center">
                    
                    <div className="text-center max-w-2xl mx-auto mb-14 sm:mb-16">
                        <h2 className="text-3xl sm:text-5xl font-black text-[#18181B] tracking-tight mb-3">
                            Kata Mereka
                        </h2>
                        <p className="text-[#71717A] text-sm sm:text-base leading-relaxed">
                            Ribuan pasangan bahagia mempercayakan momen sakral pernikahan mereka bersama Invitation by Ragnala.
                        </p>
                    </div>

                    <div className="relative w-full max-w-5xl h-[440px] sm:h-[480px] flex items-center justify-center">
                        
                        {/* Left Flanking Tilted Card (-13deg) */}
                        <div className="hidden md:block absolute left-4 lg:left-12 top-4 w-[280px] lg:w-[320px] h-[360px] lg:h-[400px] bg-white rounded-[28px] border border-[#F0EBE8] shadow-[0_8px_30px_rgba(0,0,0,0.03)] transform -rotate-[13deg] pointer-events-none opacity-85">
                            <div className="p-7 opacity-30">
                                <div className="w-12 h-12 rounded-2xl bg-[#EBDCD5] mb-4" />
                                <div className="w-32 h-4 bg-[#EBDCD5] rounded-full mb-2" />
                                <div className="w-20 h-3 bg-[#EBDCD5] rounded-full mb-6" />
                                <div className="space-y-2">
                                    <div className="w-full h-2.5 bg-[#EBDCD5] rounded-full" />
                                    <div className="w-4/5 h-2.5 bg-[#EBDCD5] rounded-full" />
                                    <div className="w-3/5 h-2.5 bg-[#EBDCD5] rounded-full" />
                                </div>
                            </div>
                        </div>

                        {/* Right Flanking Tilted Card (+13deg) */}
                        <div className="hidden md:block absolute right-4 lg:right-12 top-4 w-[280px] lg:w-[320px] h-[360px] lg:h-[400px] bg-white rounded-[28px] border border-[#F0EBE8] shadow-[0_8px_30px_rgba(0,0,0,0.03)] transform rotate-[13deg] pointer-events-none opacity-85">
                            <div className="p-7 opacity-30">
                                <div className="w-12 h-12 rounded-2xl bg-[#EBDCD5] mb-4" />
                                <div className="w-32 h-4 bg-[#EBDCD5] rounded-full mb-2" />
                                <div className="w-20 h-3 bg-[#EBDCD5] rounded-full mb-6" />
                                <div className="space-y-2">
                                    <div className="w-full h-2.5 bg-[#EBDCD5] rounded-full" />
                                    <div className="w-4/5 h-2.5 bg-[#EBDCD5] rounded-full" />
                                    <div className="w-3/5 h-2.5 bg-[#EBDCD5] rounded-full" />
                                </div>
                            </div>
                        </div>

                        {/* Center Active Envelope & Card */}
                        <div className="relative z-10 w-[330px] sm:w-[400px] lg:w-[430px] h-full flex flex-col items-center justify-end pb-3">
                            <div className="absolute bottom-3 w-full h-[220px] pointer-events-none">
                                <svg className="w-full h-full drop-shadow-[0_12px_30px_rgba(0,0,0,0.08)]" viewBox="0 0 430 220" fill="none">
                                    <polygon points="215,10 0,110 430,110" fill="#8B5CF6" />
                                    <rect x="0" y="110" width="430" height="110" rx="20" fill="#8B5CF6" />
                                </svg>
                            </div>

                            <div className="relative z-10 w-[92%] mb-8">
                                <AnimatePresence mode="wait">
                                    <motion.div
                                        key={activeTestimonialIdx}
                                        initial={{ opacity: 0, y: 35, scale: 0.96 }}
                                        animate={{ opacity: 1, y: 0, scale: 1 }}
                                        exit={{ opacity: 0, y: -35, scale: 0.96 }}
                                        transition={{ duration: 0.35, ease: [0.16, 1, 0.3, 1] }}
                                        className="bg-white border border-[#F0EBE8] rounded-[24px] p-6 sm:p-7 shadow-[0_16px_45px_rgba(0,0,0,0.09)] flex flex-col items-center text-center">
                                        
                                        <img 
                                            src={TESTIMONIALS[activeTestimonialIdx].avatar} 
                                            alt={TESTIMONIALS[activeTestimonialIdx].couple}
                                            className="w-14 h-14 rounded-2xl object-cover mb-3.5 shadow-sm border border-[#F0EBE8]" 
                                        />

                                        <div className="text-base sm:text-lg font-bold text-[#18181B] leading-tight">
                                            {TESTIMONIALS[activeTestimonialIdx].couple}
                                        </div>

                                        <div className="text-xs text-[#71717A] mt-1 mb-3 font-medium">
                                            {TESTIMONIALS[activeTestimonialIdx].template}
                                        </div>

                                        <div className="flex items-center justify-center gap-1 text-[#F59E0B] mb-4">
                                            {[...Array(5)].map((_, i) => (
                                                <Star key={i} className="w-4 h-4 fill-[#F59E0B] text-[#F59E0B]" />
                                            ))}
                                            <span className="text-xs font-bold text-[#18181B] ml-1.5">5.0</span>
                                        </div>

                                        <p className="text-xs sm:text-[0.84rem] text-[#3F3F46] leading-relaxed italic px-1">
                                            "{TESTIMONIALS[activeTestimonialIdx].quote}"
                                        </p>
                                    </motion.div>
                                </AnimatePresence>
                            </div>

                            <div className="absolute bottom-3 w-full h-[120px] pointer-events-none z-20">
                                <svg className="w-full h-full drop-shadow-[0_-4px_16px_rgba(0,0,0,0.04)]" viewBox="0 0 430 120" fill="none">
                                    <path 
                                        d="M 0 0 L 215 80 L 430 0 L 430 100 C 430 112 420 120 408 120 L 22 120 C 10 120 0 112 0 100 Z" 
                                        fill="#FFFFFF" 
                                        stroke="#F0EBE8" 
                                        strokeWidth="1.2" 
                                    />
                                    <line x1="0" y1="120" x2="215" y2="80" stroke="#F0EBE8" strokeWidth="1" opacity="0.6" />
                                    <line x1="430" y1="120" x2="215" y2="80" stroke="#F0EBE8" strokeWidth="1" opacity="0.6" />
                                </svg>
                            </div>
                        </div>

                    </div>

                    <div className="flex items-center justify-center gap-3 mt-8 z-30">
                        <button 
                            type="button" 
                            onClick={() => setActiveTestimonialIdx((prev) => (prev > 0 ? prev - 1 : TESTIMONIALS.length - 1))}
                            className="w-11 h-11 rounded-full bg-white border border-[#EBDCD5] text-[#18181B] hover:bg-[#FAF8F7] flex items-center justify-center shadow-sm transition-all"
                            aria-label="Previous">
                            <ChevronLeft className="w-5 h-5 text-[#3F3F46]" />
                        </button>
                        <button 
                            type="button" 
                            onClick={() => setActiveTestimonialIdx((prev) => (prev < TESTIMONIALS.length - 1 ? prev + 1 : 0))}
                            className="w-11 h-11 rounded-full bg-white border border-[#EBDCD5] text-[#18181B] hover:bg-[#FAF8F7] flex items-center justify-center shadow-sm transition-all"
                            aria-label="Next">
                            <ChevronRight className="w-5 h-5 text-[#3F3F46]" />
                        </button>
                    </div>

                </div>
            </section>

            {/* ── PRICING QUICK CALLOUT ──────────────────────────────────────── */}
            <section className="py-16 sm:py-20 px-4 sm:px-8 bg-[#FAF8F7] border-t border-[#F0EBE8]">
                <div className="max-w-4xl mx-auto text-center">
                    <span className="text-xs font-bold uppercase tracking-wider text-[#991B1B] bg-[#FEF2EE] px-3.5 py-1.5 rounded-full mb-3 inline-block">
                        One-Time Purchase
                    </span>
                    <h2 className="text-3xl sm:text-4xl font-extrabold text-[#18181B] tracking-tight mb-4">
                        Satu Kali Bayar, Aktif Penuh 1 Tahun
                    </h2>
                    <p className="text-[#71717A] text-sm sm:text-base leading-relaxed max-w-xl mx-auto mb-8">
                        Mulai dari Rp 99.000 / undangan tanpa biaya bulanan tersembunyi. Butuh konsultasi dulu sebelum memilih?
                    </p>
                    <div className="flex flex-col sm:flex-row items-center justify-center gap-4">
                        <button 
                            type="button" 
                            onClick={() => navigate('/harga')}
                            className="inline-flex items-center gap-2 bg-[#059669] hover:bg-[#065F46] text-white font-semibold text-sm px-8 py-3.5 rounded-full shadow-md transition-all">
                            <span>Lihat Rincian Harga & Paket</span>
                            <ArrowRight className="w-4 h-4" />
                        </button>
                        <a 
                            href="https://wa.me/6281234567890?text=Halo%20Tim%20Ragnala%2C%20saya%20ingin%20konsultasi%20paket%20undangan..." 
                            target="_blank" 
                            rel="noopener noreferrer"
                            className="inline-flex items-center gap-2 bg-white hover:bg-[#FAF8F7] text-[#18181B] font-semibold text-sm px-7 py-3.5 rounded-full border border-[#EBDCD5] shadow-sm transition-all">
                            <MessageCircle className="w-4 h-4 text-[#059669]" />
                            <span>Konsultasi Dulu via WhatsApp</span>
                        </a>
                    </div>
                </div>
            </section>
        </div>
    );
}

/* ══════════════════════════════════════════════════════════════════ */
/* ── VIEW 2: HALAMAN TENTANG KAMI (/tentang) ─────────────────────── */
/* ══════════════════════════════════════════════════════════════════ */
function AboutPage({ navigate }) {
    return (
        <div className="py-12 sm:py-20 px-4 sm:px-8">
            <div className="max-w-4xl mx-auto">
                
                {/* Header */}
                <div className="text-center mb-16">
                    <div className="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#FEF2EE] border border-[#FDECE7] text-[#991B1B] text-xs font-semibold tracking-wide mb-4">
                        <Sparkles className="w-3.5 h-3.5 text-[#F87171]" />
                        <span>Kisah & Perjalanan Kami</span>
                    </div>
                    <h1 className="text-3xl sm:text-5xl font-black text-[#18181B] tracking-tight leading-tight mb-5">
                        Perjalanan Menuju Ekosistem{' '}
                        <span className="bg-gradient-to-r from-[#DFAC42] via-[#F87171] to-[#059669] bg-clip-text text-transparent">
                            Invitation by Ragnala
                        </span>
                    </h1>
                    <p className="text-base sm:text-lg text-[#71717A] max-w-2xl mx-auto leading-relaxed">
                        Perjalanan menghadirkan standar baru undangan digital pernikahan di Indonesia sejak 2022: jujur, berkarakter budaya, dan tanpa biaya langganan yang mengikat.
                    </p>
                </div>

                {/* Milestone Timeline Card */}
                <div className="bg-[#FAF8F7] border border-[#F0EBE8] rounded-3xl p-8 sm:p-12 mb-16">
                    <h2 className="text-xl sm:text-2xl font-bold text-[#18181B] mb-8 text-center sm:text-left flex items-center gap-2.5">
                        <Clock className="w-6 h-6 text-[#059669]" />
                        <span>Kronologi Perjalanan Brand</span>
                    </h2>

                    <div className="relative border-l-2 border-[#EBDCD5] ml-4 sm:ml-6 space-y-10 pl-6 sm:pl-8">
                        
                        {/* 2022 */}
                        <div className="relative">
                            <div className="absolute -left-[33px] sm:-left-[41px] top-0 w-6 h-6 rounded-full bg-white border-4 border-[#059669] shadow-sm" />
                            <div className="text-xs font-extrabold uppercase tracking-wider text-[#059669] mb-1">
                                Tahun 2022 • Awal Mula
                            </div>
                            <h3 className="text-lg font-bold text-[#18181B] mb-2">
                                Berkah Bahagia Invitation Lahir
                            </h3>
                            <p className="text-sm text-[#71717A] leading-relaxed">
                                Bermula dari keresahan atas banyaknya platform undangan digital yang menerapkan sistem sewa bulanan dan memotong fitur jika telat bayar. Kami hadir dengan nama <strong>Berkah Bahagia</strong> dengan model transaksi sekali bayar (one-time purchase) yang adil dan transparan bagi setiap calon pengantin.
                            </p>
                        </div>

                        {/* 2023 */}
                        <div className="relative">
                            <div className="absolute -left-[33px] sm:-left-[41px] top-0 w-6 h-6 rounded-full bg-white border-4 border-[#DFAC42] shadow-sm" />
                            <div className="text-xs font-extrabold uppercase tracking-wider text-[#DFAC42] mb-1">
                                Tahun 2023 • Inovasi Budaya
                            </div>
                            <h3 className="text-lg font-bold text-[#18181B] mb-2">
                                Pelopor Format Split-Screen Desktop & Etnik Asmaraloka
                            </h3>
                            <p className="text-sm text-[#71717A] leading-relaxed">
                                Mengakomodasi kebutuhan tamu yang membuka undangan melalui laptop dan tablet, kami merilis standar arsitektur <em>Split-Screen Editorial Desktop</em> serta meluncurkan template adat keraton Jawa <strong>Asmaraloka</strong> (terinspirasi keanggunan tata upacara adat keraton nusantara) yang menuai apresiasi luas.
                            </p>
                        </div>

                        {/* 2024 & Masa Kini */}
                        <div className="relative">
                            <div className="absolute -left-[33px] sm:-left-[41px] top-0 w-6 h-6 rounded-full bg-white border-4 border-[#F87171] shadow-sm" />
                            <div className="text-xs font-extrabold uppercase tracking-wider text-[#991B1B] mb-1">
                                Masa Kini • Ekosistem Ragnala
                            </div>
                            <h3 className="text-lg font-bold text-[#18181B] mb-2">
                                Transformasi Menjadi Invitation by Ragnala
                            </h3>
                            <p className="text-sm text-[#71717A] leading-relaxed">
                                Seiring bertumbuhnya karya kami menuju ekosistem multi-produk <strong>Ragnala</strong> (<em>Invitation</em>, <em>Photobooth</em>, dan <em>Tech</em>), layanan undangan digital kami resmi hadir di <strong>invitation.ragnala.com</strong> sebagai <strong>Invitation by Ragnala</strong> dengan tagline: <em>"Setiap kabar bahagia layak dirayakan dengan meriah."</em>
                            </p>
                        </div>

                    </div>
                </div>

                {/* 3 Core Values Grid */}
                <div className="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-20">
                    <div className="bg-white border border-[#F0EBE8] rounded-2xl p-6 shadow-sm text-center flex flex-col items-center">
                        <div className="w-12 h-12 rounded-2xl bg-[#E1F8F0] text-[#065F46] flex items-center justify-center mb-4">
                            <ShieldCheck className="w-6 h-6" />
                        </div>
                        <h4 className="font-bold text-[#18181B] text-base mb-2">Kejujuran Finansial</h4>
                        <p className="text-xs text-[#71717A] leading-relaxed">
                            Tanpa skema langganan berkala atau biaya tersembunyi. Sekali bayar, undangan aktif 365 hari penuh.
                        </p>
                    </div>

                    <div className="bg-white border border-[#F0EBE8] rounded-2xl p-6 shadow-sm text-center flex flex-col items-center">
                        <div className="w-12 h-12 rounded-2xl bg-[#FEF3C7] text-[#D97706] flex items-center justify-center mb-4">
                            <Award className="w-6 h-6" />
                        </div>
                        <h4 className="font-bold text-[#18181B] text-base mb-2">Estetika Sakral</h4>
                        <p className="text-xs text-[#71717A] leading-relaxed">
                            Menghargai warisan budaya nusantara dan tipografi elegan. Menolak desain generik murahan.
                        </p>
                    </div>

                    <div className="bg-white border border-[#F0EBE8] rounded-2xl p-6 shadow-sm text-center flex flex-col items-center">
                        <div className="w-12 h-12 rounded-2xl bg-[#FEF2EE] text-[#BE123C] flex items-center justify-center mb-4">
                            <Users className="w-6 h-6" />
                        </div>
                        <h4 className="font-bold text-[#18181B] text-base mb-2">Tamu Dihormati</h4>
                        <p className="text-xs text-[#71717A] leading-relaxed">
                            Personalisasi nama tamu tanpa batas kuota dan navigasi yang sangat nyaman di ponsel maupun laptop.
                        </p>
                    </div>
                </div>

                {/* FAQ Section */}
                <div className="mb-12">
                    <div className="text-center max-w-xl mx-auto mb-10">
                        <span className="text-xs font-bold uppercase tracking-wider text-[#059669] bg-[#E1F8F0] px-3.5 py-1.5 rounded-full mb-3 inline-block">
                            Tanya Jawab
                        </span>
                        <h2 className="text-2xl sm:text-3xl font-extrabold text-[#18181B]">
                            FAQ Seputar Invitation by Ragnala
                        </h2>
                    </div>

                    <div className="space-y-3.5">
                        {ABOUT_FAQS.map((faq, i) => (
                            <FaqItem key={i} q={faq.q} a={faq.a} />
                        ))}
                    </div>
                </div>

            </div>
        </div>
    );
}

/* ══════════════════════════════════════════════════════════════════ */
/* ── VIEW 3: HALAMAN HARGA & KONSULTASI (/harga) ─────────────────── */
/* ══════════════════════════════════════════════════════════════════ */
function PricingPage({ navigate }) {
    // Interactive Consultation Form State
    const [consultName, setConsultName] = useState('');
    const [consultTheme, setConsultTheme] = useState('Jawa Keraton / Adat');
    const [consultGuests, setConsultGuests] = useState('300 - 500 Tamu');

    const handleSendConsultation = () => {
        const text = `Halo Tim Konsultan Invitation by Ragnala,\n\nSaya ${consultName || 'Calon Pengantin'} ingin konsultasi mengenai undangan pernikahan.\n• Konsep Acara: ${consultTheme}\n• Estimasi Tamu: ${consultGuests}\n\nMohon rekomendasi template dan paket terbaiknya. Terima kasih!`;
        const wa = (LANDING_SETTINGS.whatsapp_number || '6281234567890').replace(/\D+/g, '');
        const url = `https://wa.me/${wa}?text=${encodeURIComponent(text)}`;
        window.open(url, '_blank');
    };

    return (
        <div className="py-12 sm:py-20 px-4 sm:px-8">
            <div className="max-w-5xl mx-auto">
                
                {/* Header */}
                <div className="text-center mb-16 max-w-3xl mx-auto">
                    <div className="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#FEF2EE] border border-[#FDECE7] text-[#991B1B] text-xs font-semibold tracking-wide mb-4">
                        <Sparkles className="w-3.5 h-3.5 text-[#F87171]" />
                        <span>Investasi Transparan Tanpa Biaya Tersembunyi</span>
                    </div>
                    <h1 className="text-3xl sm:text-5xl font-black text-[#18181B] tracking-tight leading-tight mb-5">
                        Harga Sederhana untuk Momen{' '}
                        <span className="bg-gradient-to-r from-[#DFAC42] via-[#F87171] to-[#059669] bg-clip-text text-transparent">
                            Sekali Seumur Hidup
                        </span>
                    </h1>
                    <p className="text-base sm:text-lg text-[#71717A] leading-relaxed">
                        Sekali bayar, aktif 1 tahun (365 hari) penuh. Tanpa langganan bulanan yang membebani, tanpa potongan saat mengedit data.
                    </p>
                </div>

                {/* 2 Pricing Packages Grid */}
                <div className="grid grid-cols-1 md:grid-cols-2 gap-8 mb-20">
                    
                    {/* Paket Mandiri (Buat Sendiri / DIY) */}
                    <div className="bg-white border border-[#F0EBE8] rounded-3xl p-8 sm:p-10 shadow-sm flex flex-col justify-between hover:shadow-md transition-shadow">
                        <div>
                            <div className="flex items-center justify-between mb-4">
                                <span className="text-xs font-bold uppercase tracking-wider text-[#71717A] bg-[#FAF8F7] px-3 py-1 rounded-full">
                                    {LANDING_SETTINGS.diy_title}
                                </span>
                            </div>
                            <div className="flex items-baseline gap-1 mb-3">
                                <span className="text-xs font-semibold text-[#71717A] mr-1">Mulai</span>
                                <span className="text-2xl font-bold text-[#18181B]">Rp</span>
                                <span className="text-5xl font-black text-[#18181B] tracking-tight">
                                    {formatRupiahNumber(Math.min(...TEMPLATES.map(t => Number(t.priceNumeric || 99000))))}
                                </span>
                                <span className="text-xs text-[#71717A]">/ undangan</span>
                            </div>
                            <p className="text-sm text-[#71717A] mb-8 leading-relaxed">
                                {LANDING_SETTINGS.diy_subtitle}
                            </p>

                            <div className="space-y-3.5 text-xs sm:text-sm text-[#3F3F46] border-t border-[#F0EBE8] pt-6 mb-8">
                                <div className="flex items-center gap-2.5">
                                    <Check className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                    <span>Masa Aktif 365 Hari Penuh</span>
                                </div>
                                <div className="flex items-center gap-2.5">
                                    <Check className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                    <span>Tamu Tak Terbatas (Unlimited Guests)</span>
                                </div>
                                <div className="flex items-center gap-2.5">
                                    <Check className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                    <span>Pilihan Semua Koleksi Template Aktif</span>
                                </div>
                                <div className="flex items-center gap-2.5">
                                    <Check className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                    <span>Manajemen RSVP &amp; Buku Tamu Doa</span>
                                </div>
                                <div className="flex items-center gap-2.5">
                                    <Check className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                    <span>Amplop Digital &amp; QRIS Instan</span>
                                </div>
                                <div className="flex items-center gap-2.5">
                                    <Check className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                    <span>Integrasi Google Maps Navigasi</span>
                                </div>
                                <div className="flex items-center gap-2.5">
                                    <Check className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                    <span>Wedding Photobooth &amp; 5 Filter Foto Tamu</span>
                                </div>
                            </div>
                        </div>

                        <a href="/register" className="w-full text-center py-3.5 rounded-full border border-[#EBDCD5] hover:bg-[#FAF8F7] text-sm font-semibold text-[#18181B] transition-colors">
                            Buat Sendiri di Dashboard
                        </a>
                    </div>

                    {/* Paket Terima Jadi (Concierge / Dibuatkan Admin) */}
                    <div className="bg-white border-2 border-[#059669] rounded-3xl p-8 sm:p-10 shadow-[0_20px_50px_rgba(5,150,105,0.12)] flex flex-col justify-between relative overflow-hidden">
                        <div className="absolute top-0 right-0 bg-[#059669] text-white text-[0.7rem] font-extrabold uppercase px-6 py-1.5 rounded-bl-2xl tracking-wider">
                            Terima Beres
                        </div>

                        <div>
                            <div className="flex items-center justify-between mb-4">
                                <span className="text-xs font-bold uppercase tracking-wider text-[#065F46] bg-[#E1F8F0] px-3 py-1 rounded-full">
                                    {LANDING_SETTINGS.concierge_title}
                                </span>
                            </div>
                            <div className="flex items-baseline gap-1 mb-3">
                                <span className="text-2xl font-bold text-[#18181B]">Rp</span>
                                <span className="text-5xl font-black text-[#18181B] tracking-tight">
                                    {formatRupiahNumber(LANDING_SETTINGS.concierge_price)}
                                </span>
                                <span className="text-xs text-[#71717A]">/ undangan</span>
                            </div>
                            <p className="text-sm text-[#71717A] mb-8 leading-relaxed">
                                {LANDING_SETTINGS.concierge_subtitle}
                            </p>

                            <div className="space-y-3.5 text-xs sm:text-sm text-[#3F3F46] border-t border-[#F0EBE8] pt-6 mb-8">
                                <div className="flex items-center gap-2.5 font-semibold text-[#18181B]">
                                    <Check className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                    <span>Semua Fitur Paket Mandiri</span>
                                </div>
                                <div className="flex items-center gap-2.5">
                                    <Check className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                    <span>Tim Admin Isikan Foto, Acara &amp; Lagu Sampai Jadi</span>
                                </div>
                                <div className="flex items-center gap-2.5">
                                    <Check className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                    <span>Dapat Link Portal &amp; PIN Khusus Pengantin</span>
                                </div>
                                <div className="flex items-center gap-2.5">
                                    <Check className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                    <span>Generator Kirim WhatsApp &amp; Pantau RSVP Sendiri</span>
                                </div>
                                <div className="flex items-center gap-2.5">
                                    <Check className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                    <span>Wedding Photobooth (Single &amp; Photostrip 3-Pose)</span>
                                </div>
                                <div className="flex items-center gap-2.5">
                                    <Check className="w-4 h-4 text-[#059669] flex-shrink-0" />
                                    <span>Prioritas Dukungan &amp; Revisi via WhatsApp</span>
                                </div>
                            </div>
                        </div>

                        <a href={buildConciergeWaUrl()} target="_blank" rel="noopener noreferrer" className="w-full text-center py-4 rounded-full bg-[#059669] hover:bg-[#065F46] text-white text-sm font-semibold shadow-[0_4px_14px_rgba(5,150,105,0.28)] transition-all inline-flex items-center justify-center gap-2">
                            <MessageCircle className="w-4 h-4" />
                            <span>Pesan Terima Jadi via WhatsApp</span>
                        </a>
                    </div>

                </div>

                {/* ── FITUR KONSULTASI DULU (INTERACTIVE WEDDING CONSULTANT WIDGET) ── */}
                <div className="bg-gradient-to-br from-[#FEF2EE] via-white to-[#E1F8F0] border border-[#F0EBE8] rounded-3xl p-8 sm:p-12 mb-20 shadow-sm relative overflow-hidden">
                    <div className="max-w-3xl mx-auto flex flex-col md:flex-row items-center gap-8">
                        
                        <div className="flex-1 text-center md:text-left">
                            <div className="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-[#EBDCD5] text-[#991B1B] text-xs font-semibold mb-3">
                                <PhoneCall className="w-3.5 h-3.5 text-[#F87171]" />
                                <span>Konsultasi Dulu, Gratis!</span>
                            </div>
                            <h3 className="text-2xl sm:text-3xl font-extrabold text-[#18181B] mb-3">
                                Masih Bingung Memilih Template?
                            </h3>
                            <p className="text-sm text-[#71717A] leading-relaxed mb-4">
                                Tim Wedding Consultant kami siap membantu memilihkan palet warna, konsep adat/modern, serta susunan undangan yang paling serasi dengan hari bahagiamu.
                            </p>
                            <div className="text-xs text-[#059669] font-semibold flex items-center justify-center md:justify-start gap-1.5">
                                <Clock className="w-3.5 h-3.5" />
                                <span>Respon cepat 5–15 menit setiap hari kerja</span>
                            </div>
                        </div>

                        {/* Interactive Widget Box */}
                        <div className="w-full md:w-[320px] bg-white border border-[#EBDCD5] rounded-2xl p-5 shadow-sm flex flex-col gap-3">
                            <div>
                                <label className="text-[0.7rem] font-bold text-[#71717A] uppercase">Nama Calon Pengantin:</label>
                                <input 
                                    type="text" 
                                    value={consultName}
                                    onChange={(e) => setConsultName(e.target.value)}
                                    placeholder="Contoh: Dimas & Sarah"
                                    className="w-full text-xs bg-[#FAF8F7] border border-[#EBDCD5] rounded-lg px-3 py-2 text-[#18181B] font-semibold outline-none focus:border-[#059669] mt-1"
                                />
                            </div>

                            <div>
                                <label className="text-[0.7rem] font-bold text-[#71717A] uppercase">Konsep Acara:</label>
                                <select 
                                    value={consultTheme}
                                    onChange={(e) => setConsultTheme(e.target.value)}
                                    className="w-full text-xs bg-[#FAF8F7] border border-[#EBDCD5] rounded-lg px-3 py-2 text-[#18181B] font-semibold outline-none focus:border-[#059669] mt-1">
                                    <option value="Jawa Keraton / Adat Tradisional">Jawa Keraton / Adat Tradisional</option>
                                    <option value="Modern Minimalis Botanical">Modern Minimalis Botanical</option>
                                    <option value="Romantic Castle / European">Romantic Castle / European</option>
                                    <option value="Muslim Wedding / Syar'i">Muslim Wedding / Syar'i</option>
                                    <option value="Lainnya / Masih Belum Pasti">Lainnya / Masih Belum Pasti</option>
                                </select>
                            </div>

                            <div>
                                <label className="text-[0.7rem] font-bold text-[#71717A] uppercase">Perkiraan Jumlah Tamu:</label>
                                <select 
                                    value={consultGuests}
                                    onChange={(e) => setConsultGuests(e.target.value)}
                                    className="w-full text-xs bg-[#FAF8F7] border border-[#EBDCD5] rounded-lg px-3 py-2 text-[#18181B] font-semibold outline-none focus:border-[#059669] mt-1">
                                    <option value="Di bawah 200 Tamu (Intimate)">Di bawah 200 Tamu (Intimate)</option>
                                    <option value="300 - 500 Tamu (Sedang)">300 - 500 Tamu (Sedang)</option>
                                    <option value="500 - 1000 Tamu (Besar)">500 - 1000 Tamu (Besar)</option>
                                    <option value="Lebih dari 1000 Tamu (Grand)">Lebih dari 1000 Tamu (Grand)</option>
                                </select>
                            </div>

                            <button 
                                type="button" 
                                onClick={handleSendConsultation}
                                className="w-full py-3 bg-[#059669] hover:bg-[#065F46] text-white rounded-xl text-xs font-semibold flex items-center justify-center gap-2 shadow-sm transition-all mt-1">
                                <MessageCircle className="w-4 h-4" />
                                <span>Mulai Konsultasi WhatsApp</span>
                            </button>
                        </div>

                    </div>
                </div>

                {/* FAQ Section */}
                <div className="mb-12">
                    <div className="text-center max-w-xl mx-auto mb-10">
                        <span className="text-xs font-bold uppercase tracking-wider text-[#059669] bg-[#E1F8F0] px-3.5 py-1.5 rounded-full mb-3 inline-block">
                            FAQ Biaya
                        </span>
                        <h2 className="text-2xl sm:text-3xl font-extrabold text-[#18181B]">
                            Pertanyaan Seputar Harga & Transaksi
                        </h2>
                    </div>

                    <div className="space-y-3.5">
                        {PRICING_FAQS.map((faq, i) => (
                            <FaqItem key={i} q={faq.q} a={faq.a} />
                        ))}
                    </div>
                </div>

            </div>
        </div>
    );
}

/* ══════════════════════════════════════════════════════════════════ */
/* ── VIEW 4: HALAMAN UNDANGAN FISIK (/layanan/undangan-fisik) ────── */
/* ══════════════════════════════════════════════════════════════════ */
function PhysicalInvitationPage({ navigate }) {
    const [emailWaitlist, setEmailWaitlist] = useState('');
    const [waitlistDone, setWaitlistDone] = useState(false);

    const handleJoinWaitlist = (e) => {
        e.preventDefault();
        if (emailWaitlist) {
            setWaitlistDone(true);
        }
    };

    return (
        <div className="py-12 sm:py-20 px-4 sm:px-8">
            <div className="max-w-4xl mx-auto text-center">
                
                {/* Coming Soon Pill */}
                <div className="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#FEF2EE] border border-[#FDECE7] text-[#991B1B] text-xs font-bold tracking-wider uppercase mb-5">
                    <Clock className="w-3.5 h-3.5 text-[#F87171]" />
                    <span>Segera Hadir • Kuartal 1 2025</span>
                </div>

                <h1 className="text-3xl sm:text-5xl font-black text-[#18181B] tracking-tight leading-tight mb-5 max-w-2xl mx-auto">
                    Undangan Cetak & Hardcover Mewah{' '}
                    <span className="bg-gradient-to-r from-[#DFAC42] via-[#F87171] to-[#059669] bg-clip-text text-transparent">
                        Terintegrasi Digital
                    </span>
                </h1>

                <p className="text-base sm:text-lg text-[#71717A] max-w-xl mx-auto leading-relaxed mb-12">
                    Harmoni antara kemewahan sentuhan kertas bertekstur, cap lilin (wax seal), dan foil emas 24K dengan teknologi barcode QR yang langsung membuka undangan digital Ragnala Anda.
                </p>

                {/* Preview Showcase Card */}
                <div className="bg-[#FAF8F7] border border-[#F0EBE8] rounded-3xl p-8 sm:p-12 mb-14 text-left shadow-sm">
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div className="bg-white p-5 rounded-2xl border border-[#F0EBE8]">
                            <div className="text-[#DFAC42] font-black text-xl mb-1">01</div>
                            <div className="font-bold text-[#18181B] text-sm mb-1">24K Gold Foil Emboss</div>
                            <div className="text-xs text-[#71717A] leading-relaxed">
                                Nama mempelai dicetak timbul dengan foil emas berkilau bertekstur mewah.
                            </div>
                        </div>

                        <div className="bg-white p-5 rounded-2xl border border-[#F0EBE8]">
                            <div className="text-[#059669] font-black text-xl mb-1">02</div>
                            <div className="font-bold text-[#18181B] text-sm mb-1">Kertas Kalkir & Wax Seal</div>
                            <div className="text-xs text-[#71717A] leading-relaxed">
                                Balutan vellum paper tembus pandang dengan segel cap lilin custom monogram.
                            </div>
                        </div>

                        <div className="bg-white p-5 rounded-2xl border border-[#F0EBE8]">
                            <div className="text-[#BE123C] font-black text-xl mb-1">03</div>
                            <div className="font-bold text-[#18181B] text-sm mb-1">Smart QR Code Bridge</div>
                            <div className="text-xs text-[#71717A] leading-relaxed">
                                Tamu cukup scan barcode di undangan fisik untuk langsung membuka peta Google Maps & RSVP.
                            </div>
                        </div>
                    </div>

                    {/* Waiting List Box */}
                    <div className="bg-white border border-[#EBDCD5] rounded-2xl p-6 sm:p-8 text-center max-w-xl mx-auto">
                        <h3 className="text-lg font-bold text-[#18181B] mb-2">
                            Dapatkan Diskon Pre-Launch 25%
                        </h3>
                        <p className="text-xs text-[#71717A] mb-5">
                            Daftarkan WhatsApp Anda untuk menjadi pasangan pertama yang mendapatkan akses peluncuran katalog fisik kami.
                        </p>

                        {waitlistDone ? (
                            <div className="p-4 rounded-xl bg-[#E1F8F0] border border-[#059669]/20 text-[#065F46] text-xs font-bold flex items-center justify-center gap-2">
                                <CheckCircle2 className="w-4 h-4" />
                                <span>Terima kasih! Anda telah terdaftar dalam Antrean VIP Pre-Launch.</span>
                            </div>
                        ) : (
                            <form onSubmit={handleJoinWaitlist} className="flex flex-col sm:flex-row gap-2.5 max-w-md mx-auto">
                                <input 
                                    type="text" 
                                    required
                                    value={emailWaitlist}
                                    onChange={(e) => setEmailWaitlist(e.target.value)}
                                    placeholder="Nomor WhatsApp (0812xxxxxxxx)"
                                    className="flex-1 text-xs bg-[#FAF8F7] border border-[#EBDCD5] rounded-full px-4 py-3 outline-none focus:border-[#059669] text-[#18181B]"
                                />
                                <button 
                                    type="submit" 
                                    className="bg-[#059669] hover:bg-[#065F46] text-white text-xs font-bold px-6 py-3 rounded-full transition-all shadow-sm">
                                    Gabung VIP List
                                </button>
                            </form>
                        )}
                    </div>
                </div>

                <div className="flex justify-center">
                    <button 
                        type="button" 
                        onClick={() => navigate('/')} 
                        className="inline-flex items-center gap-2 text-sm font-semibold text-[#059669] hover:underline">
                        <ArrowRight className="w-4 h-4 rotate-180" />
                        <span>Kembali ke Beranda</span>
                    </button>
                </div>

            </div>
        </div>
    );
}

/* ── COMPONENT: HALAMAN KATALOG TEMPLATE DENGAN FILTER KATEGORI ───── */
function TemplateCatalogPage({ navigate }) {
    const [selectedParent, setSelectedParent] = useState('all');
    const [selectedSub, setSelectedSub] = useState('all');
    const [searchQuery, setSearchQuery] = useState('');

    // Parent categories with dynamic count
    const parentCategoriesWithCount = useMemo(() => {
        const parents = CATEGORY_TREE.map((parent) => ({
            ...parent,
            count: TEMPLATES.filter(
                (t) => t.parentCategory === parent.id || t.category === parent.id
            ).length,
            children: (parent.children || []).map((sub) => ({
                ...sub,
                count: TEMPLATES.filter((t) => t.category === sub.id).length,
            })),
        }));

        return [
            { id: 'all', label: 'Semua Koleksi', count: TEMPLATES.length, children: [] },
            ...parents,
        ];
    }, []);

    const activeParentObj = useMemo(() => {
        if (selectedParent === 'all') return null;
        return parentCategoriesWithCount.find((p) => p.id === selectedParent) || null;
    }, [selectedParent, parentCategoriesWithCount]);

    // Filter templates based on parent category, sub-category, and search query
    const filteredTemplates = useMemo(() => {
        return TEMPLATES.filter((tpl) => {
            const matchParent =
                selectedParent === 'all' ||
                tpl.parentCategory === selectedParent ||
                tpl.category === selectedParent;
            const matchSub =
                selectedSub === 'all' || tpl.category === selectedSub;
            const query = searchQuery.trim().toLowerCase();
            const matchSearch = query === '' ||
                (tpl.name || '').toLowerCase().includes(query) ||
                (tpl.series || '').toLowerCase().includes(query) ||
                (tpl.tag || '').toLowerCase().includes(query) ||
                (tpl.categoryLabel || '').toLowerCase().includes(query) ||
                (tpl.description || '').toLowerCase().includes(query);
            return matchParent && matchSub && matchSearch;
        });
    }, [selectedParent, selectedSub, searchQuery]);

    const handleSelectParent = (parentId) => {
        setSelectedParent(parentId);
        setSelectedSub('all');
    };

    return (
        <div className="py-12 sm:py-20 px-4 sm:px-8">
            <div className="max-w-6xl mx-auto">
                
                {/* Header */}
                <div className="text-center mb-12 sm:mb-16 max-w-3xl mx-auto">
                    <div className="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#FEF2EE] border border-[#FDECE7] text-[#991B1B] text-xs font-semibold tracking-wide mb-4">
                        <Sparkles className="w-3.5 h-3.5 text-[#F87171]" />
                        <span>Koleksi Masterpiece Ragnala</span>
                    </div>
                    <h1 className="text-3xl sm:text-5xl font-black text-[#18181B] tracking-tight leading-tight mb-5">
                        Katalog Desain Template{' '}
                        <span className="bg-gradient-to-r from-[#DFAC42] via-[#F87171] to-[#059669] bg-clip-text text-transparent">
                            Undangan Digital
                        </span>
                    </h1>
                    <p className="text-base sm:text-lg text-[#71717A] leading-relaxed">
                        Pilih kategori acara — mulai dari pernikahan adat hingga syukuran keluarga seperti khitanan dan aqiqah — dengan standar <em>Split-Screen Editorial Desktop</em>, Studio Kreasi, dan Photobooth interaktif.
                    </p>
                </div>

                {/* Filter & Search Toolbar */}
                <div className="bg-[#FAF8F7] border border-[#EBDCD5] rounded-3xl p-4 sm:p-6 mb-10 shadow-sm">
                    <div className="flex flex-col lg:flex-row items-center justify-between gap-4">
                        
                        {/* Parent Category Pills */}
                        <div className="flex items-center gap-2 overflow-x-auto w-full lg:w-auto pb-2 lg:pb-0 scrollbar-none">
                            {parentCategoriesWithCount.map((cat) => {
                                const isActive = selectedParent === cat.id;
                                return (
                                    <button
                                        key={cat.id}
                                        type="button"
                                        onClick={() => handleSelectParent(cat.id)}
                                        className={`px-4 py-2 rounded-2xl text-xs sm:text-sm font-semibold transition-all whitespace-nowrap cursor-pointer border flex items-center gap-1.5 ${
                                            isActive
                                                ? 'bg-[#059669] text-white border-[#059669] shadow-[0_4px_14px_rgba(5,150,105,0.25)]'
                                                : 'bg-white text-[#52525B] hover:text-[#18181B] border-[#EBDCD5] hover:bg-[#FAF8F7]'
                                        }`}>
                                        <span>{cat.label}</span>
                                        <span className={`text-[0.65rem] font-bold px-1.5 py-0.2 rounded-full ${
                                            isActive ? 'bg-white/20 text-white' : 'bg-[#E1F8F0] text-[#065F46]'
                                        }`}>
                                            {cat.count}
                                        </span>
                                    </button>
                                );
                            })}
                        </div>

                        {/* Search Input Box */}
                        <div className="relative w-full lg:w-72">
                            <Search className="w-4 h-4 text-[#71717A] absolute left-3.5 top-1/2 -translate-y-1/2" />
                            <input
                                type="text"
                                value={searchQuery}
                                onChange={(e) => setSearchQuery(e.target.value)}
                                placeholder="Cari nama tema atau kategori..."
                                className="w-full pl-10 pr-8 py-2 text-xs sm:text-sm bg-white border border-[#EBDCD5] rounded-2xl text-[#18181B] placeholder-[#A1A1AA] outline-none focus:border-[#059669] focus:ring-2 focus:ring-[#059669]/20"
                            />
                            {searchQuery && (
                                <button
                                    type="button"
                                    onClick={() => setSearchQuery('')}
                                    className="absolute right-3 top-1/2 -translate-y-1/2 text-[#71717A] hover:text-[#18181B] border-0 bg-transparent cursor-pointer p-0">
                                    <X className="w-3.5 h-3.5" />
                                </button>
                            )}
                        </div>

                    </div>

                    {/* Sub-Category Pills (tampil saat kategori induk memiliki sub-kategori) */}
                    {activeParentObj && activeParentObj.children && activeParentObj.children.length > 0 && (
                        <div className="mt-3 pt-3 border-t border-[#EBDCD5]/70 flex items-center gap-2 overflow-x-auto pb-1 scrollbar-none">
                            <span className="text-[0.7rem] font-bold uppercase tracking-wider text-[#71717A] mr-1 whitespace-nowrap">
                                Sub-kategori:
                            </span>
                            <button
                                type="button"
                                onClick={() => setSelectedSub('all')}
                                className={`px-3.5 py-1.5 rounded-xl text-xs font-semibold transition-all whitespace-nowrap cursor-pointer border flex items-center gap-1.5 ${
                                    selectedSub === 'all'
                                        ? 'bg-[#18181B] text-white border-[#18181B]'
                                        : 'bg-white text-[#52525B] hover:text-[#18181B] border-[#EBDCD5]'
                                }`}>
                                <span>Semua {activeParentObj.label}</span>
                                <span className={`text-[0.62rem] font-bold px-1.5 rounded-full ${
                                    selectedSub === 'all' ? 'bg-white/20 text-white' : 'bg-[#FAF8F7] text-[#52525B]'
                                }`}>
                                    {activeParentObj.count}
                                </span>
                            </button>
                            {activeParentObj.children.map((sub) => {
                                const isSubActive = selectedSub === sub.id;
                                return (
                                    <button
                                        key={sub.id}
                                        type="button"
                                        onClick={() => setSelectedSub(sub.id)}
                                        className={`px-3.5 py-1.5 rounded-xl text-xs font-semibold transition-all whitespace-nowrap cursor-pointer border flex items-center gap-1.5 ${
                                            isSubActive
                                                ? 'bg-[#18181B] text-white border-[#18181B]'
                                                : 'bg-white text-[#52525B] hover:text-[#18181B] border-[#EBDCD5]'
                                        }`}>
                                        <span>{sub.label}</span>
                                        <span className={`text-[0.62rem] font-bold px-1.5 rounded-full ${
                                            isSubActive ? 'bg-white/20 text-white' : 'bg-[#E1F8F0] text-[#065F46]'
                                        }`}>
                                            {sub.count}
                                        </span>
                                    </button>
                                );
                            })}
                        </div>
                    )}

                    {/* Filter Status Bar */}
                    <div className="mt-4 pt-3 border-t border-[#EBDCD5]/60 flex items-center justify-between text-xs text-[#71717A]">
                        <div>
                            Menampilkan <strong className="text-[#18181B]">{filteredTemplates.length}</strong> template dari total {TEMPLATES.length} karya resmi.
                        </div>
                        {(selectedParent !== 'all' || selectedSub !== 'all' || searchQuery) && (
                            <button
                                type="button"
                                onClick={() => { setSelectedParent('all'); setSelectedSub('all'); setSearchQuery(''); }}
                                className="text-[#059669] font-bold hover:underline border-0 bg-transparent cursor-pointer p-0">
                                Reset Filter
                            </button>
                        )}
                    </div>
                </div>

                {/* Templates Grid */}
                {filteredTemplates.length > 0 ? (
                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-20">
                        {filteredTemplates.map((tpl) => (
                            <div 
                                key={tpl.id}
                                className="bg-white border border-[#EBDCD5] rounded-[28px] overflow-hidden shadow-[0_8px_30px_rgba(0,0,0,0.04)] hover:shadow-[0_16px_45px_rgba(220,140,130,0.18)] transition-all duration-300 flex flex-col justify-between group">
                                
                                {/* Card Top Image with Overlay Badges */}
                                <div className="relative aspect-[16/11] overflow-hidden bg-[#FAF8F7]">
                                    <img 
                                        src={tpl.cover} 
                                        alt={tpl.name}
                                        className="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" 
                                    />
                                    <div className="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-black/10 pointer-events-none" />
                                    
                                    {/* Category & Series Badges */}
                                    <div className="absolute top-3 left-3 right-3 flex items-center justify-between">
                                        <span className={`text-[0.7rem] font-bold px-3 py-1 rounded-full ${tpl.badgeBg} ${tpl.badgeText} shadow-sm backdrop-blur-sm`}>
                                            {tpl.tag}
                                        </span>
                                        <span className="text-[0.72rem] font-extrabold px-3 py-1 rounded-full bg-white/95 text-[#18181B] shadow-sm backdrop-blur-sm">
                                            {tpl.price}
                                        </span>
                                    </div>

                                    {/* Palette Swatches */}
                                    <div className="absolute bottom-3 left-3 flex items-center gap-1.5 bg-black/40 backdrop-blur-md px-2.5 py-1 rounded-full">
                                        <span className="text-[0.62rem] text-white/90 font-medium mr-1">Palet:</span>
                                        {tpl.palette.map((c, i) => (
                                            <span 
                                                key={i} 
                                                className="w-3 h-3 rounded-full border border-white/60 shadow-sm inline-block" 
                                                style={{ backgroundColor: c }} 
                                            />
                                        ))}
                                    </div>

                                    <div className="absolute bottom-3 right-3">
                                        <span className="text-[0.65rem] font-bold text-white bg-[#059669]/90 backdrop-blur-md px-2.5 py-1 rounded-full">
                                            365 Hari Aktif
                                        </span>
                                    </div>
                                </div>

                                {/* Card Body */}
                                <div className="p-6 flex-1 flex flex-col justify-between">
                                    <div>
                                        <div className="flex items-center justify-between gap-2 mb-1.5">
                                            <span className="text-[0.68rem] font-bold uppercase tracking-wider text-[#059669]">
                                                {tpl.categoryLabel || tpl.series}
                                            </span>
                                        </div>
                                        <h3 className="text-xl font-bold text-[#18181B] group-hover:text-[#059669] transition-colors mb-0.5">
                                            {tpl.name}
                                        </h3>
                                        <div className="text-[0.7rem] font-medium text-[#71717A] mb-2.5">
                                            {tpl.series}
                                        </div>
                                        <p className="text-xs sm:text-sm text-[#71717A] leading-relaxed mb-4">
                                            {tpl.description}
                                        </p>

                                        {/* Features List */}
                                        <div className="flex flex-wrap gap-1.5 mb-6">
                                            {tpl.features.map((feat, i) => (
                                                <span key={i} className="text-[0.68rem] bg-[#FAF8F7] border border-[#EBDCD5] text-[#52525B] px-2.5 py-1 rounded-lg">
                                                    ✓ {feat}
                                                </span>
                                            ))}
                                        </div>
                                    </div>

                                    {/* Card Action Buttons */}
                                    <div className="pt-4 border-t border-[#F0EBE8] flex flex-col gap-2">
                                        <div className="flex items-center gap-2">
                                            <a
                                                href={tpl.demoUrl}
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                className="flex-1 py-2.5 px-3 rounded-xl bg-[#FAF8F7] hover:bg-[#F3ECE9] text-xs font-bold text-[#18181B] border border-[#EBDCD5] text-center flex items-center justify-center gap-1.5 transition-all">
                                                <span>Live Demo</span>
                                                <ArrowUpRight className="w-3.5 h-3.5 text-[#71717A]" />
                                            </a>

                                            <a
                                                href="/register"
                                                className="flex-1 py-2.5 px-3 rounded-xl bg-[#059669] hover:bg-[#065F46] text-white text-xs font-bold text-center flex items-center justify-center gap-1.5 transition-all shadow-[0_4px_12px_rgba(5,150,105,0.2)]">
                                                <span>Buat Sendiri</span>
                                                <ArrowRight className="w-3.5 h-3.5" />
                                            </a>
                                        </div>
                                        <a
                                            href={buildConciergeWaUrl(tpl.name)}
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            className="w-full py-2 px-3 rounded-xl bg-[#FEF2EE] hover:bg-[#FDECE7] text-[#991B1B] border border-[#FECACA] text-xs font-bold text-center flex items-center justify-center gap-1.5 transition-all">
                                            <MessageCircle className="w-3.5 h-3.5 text-[#F87171]" />
                                            <span>Pesan Terima Jadi via WhatsApp</span>
                                        </a>
                                    </div>
                                </div>

                            </div>
                        ))}
                    </div>
                ) : (
                    /* Empty Search State */
                    <div className="text-center py-16 bg-[#FAF8F7] rounded-3xl border border-[#EBDCD5] mb-20 p-8">
                        <div className="w-14 h-14 rounded-2xl bg-[#FEF2EE] text-[#BE123C] flex items-center justify-center mx-auto mb-4">
                            <Search className="w-7 h-7" />
                        </div>
                        <h3 className="text-lg font-bold text-[#18181B] mb-2">Tidak Menemukan Template yang Cocok</h3>
                        <p className="text-sm text-[#71717A] max-w-md mx-auto mb-6">
                            Tidak ada desain yang sesuai dengan kata kunci "{searchQuery}" pada kategori yang dipilih.
                        </p>
                        <button
                            type="button"
                            onClick={() => { setSelectedParent('all'); setSelectedSub('all'); setSearchQuery(''); }}
                            className="px-6 py-2.5 bg-[#059669] text-white rounded-full text-xs font-bold shadow-md hover:bg-[#065F46] transition-all cursor-pointer">
                            Tampilkan Semua Template
                        </button>
                    </div>
                )}

                {/* Bottom Custom Consultation Banner */}
                <div className="bg-gradient-to-r from-[#FEF2EE] via-[#FFF8ED] to-[#E1F8F0] border border-[#EBDCD5] rounded-[32px] p-8 sm:p-12 shadow-sm flex flex-col md:flex-row items-center justify-between gap-8 mb-16">
                    <div className="max-w-xl">
                        <span className="text-xs font-bold uppercase tracking-wider text-[#991B1B] bg-white/80 px-3 py-1 rounded-full mb-3 inline-block">
                            Layanan Desain Khusus & Adat
                        </span>
                        <h3 className="text-2xl sm:text-3xl font-black text-[#18181B] tracking-tight mb-2">
                            Punya Konsep Adat Tertentu atau Ingin Kustom Khusus?
                        </h3>
                        <p className="text-sm text-[#71717A] leading-relaxed">
                            Tim desainer dan wedding consultant Ragnala siap membantu mewujudkan tema impian Anda—mulai dari adat Batak, Minang, Sunda, Bugis, hingga konsep Modern Luxury International.
                        </p>
                    </div>
                    <a 
                        href="https://wa.me/6281234567890?text=Halo%20Tim%20Desain%20Ragnala%2C%20saya%20tertarik%20dengan%20katalog%20template%20dan%20ingin%20konsultasi%20desain%20khusus..."
                        target="_blank" 
                        rel="noopener noreferrer"
                        className="inline-flex items-center gap-2 bg-[#059669] hover:bg-[#065F46] text-white font-bold text-sm px-8 py-3.5 rounded-full shadow-[0_6px_20px_rgba(5,150,105,0.28)] hover:shadow-[0_8px_25px_rgba(5,150,105,0.38)] transition-all whitespace-nowrap">
                        <PhoneCall className="w-4 h-4" />
                        <span>Konsultasi Desain via WhatsApp</span>
                    </a>
                </div>

            </div>
        </div>
    );
}

/* ══════════════════════════════════════════════════════════════════ */
/* ── APP ROOT ROUTER ─────────────────────────────────────────────── */
/* ══════════════════════════════════════════════════════════════════ */
export default function LandingApp() {
    const rootEl = document.getElementById('landing-root');
    const isAuth = rootEl?.getAttribute('data-auth') === 'true';

    // Read initial path from Laravel blade or window location
    const [currentPath, setCurrentPath] = useState(() => {
        return window.location.pathname || '/';
    });

    const navigate = (path) => {
        if (path.startsWith('/#')) {
            const anchor = path.replace('/#', '');
            if (currentPath !== '/') {
                window.history.pushState({}, '', '/');
                setCurrentPath('/');
                setTimeout(() => {
                    const el = document.getElementById(anchor);
                    if (el) el.scrollIntoView({ behavior: 'smooth' });
                }, 100);
            } else {
                const el = document.getElementById(anchor);
                if (el) el.scrollIntoView({ behavior: 'smooth' });
            }
            return;
        }

        window.history.pushState({}, '', path);
        setCurrentPath(path);
        window.scrollTo({ top: 0, behavior: 'smooth' });
    };

    // Support browser back / forward buttons
    useEffect(() => {
        const handlePopState = () => {
            setCurrentPath(window.location.pathname || '/');
        };
        window.addEventListener('popstate', handlePopState);
        return () => window.removeEventListener('popstate', handlePopState);
    }, []);

    return (
        <div className="min-h-screen bg-[#FAEDE8] text-[#3F3F46] font-['Outfit',sans-serif] selection:bg-[#FDECE7] selection:text-[#059669] p-3 sm:p-6 lg:p-8 flex justify-center relative">
            
            {/* Global Fixed Floating Animated Navbar with Mega Menu */}
            <MainNavbar currentPath={currentPath} navigate={navigate} isAuth={isAuth} />

            {/* Grand Outer Frame */}
            <div className="w-full max-w-[1580px] bg-[#FFFFFF] rounded-2xl sm:rounded-[32px] shadow-[0_24px_70px_rgba(220,140,130,0.15),0_4px_20px_rgba(0,0,0,0.03)] border border-[#F0EBE8] overflow-hidden flex flex-col pt-16 sm:pt-20">
                
                {/* View Switcher */}
                <main className="flex-1">
                    {currentPath === '/tentang' && <AboutPage navigate={navigate} />}
                    {currentPath === '/harga' && <PricingPage navigate={navigate} />}
                    {currentPath === '/layanan/undangan-fisik' && <PhysicalInvitationPage navigate={navigate} />}
                    {(currentPath === '/template' || currentPath === '/templates') && <TemplateCatalogPage navigate={navigate} />}
                    {(currentPath === '/' || currentPath === '') && <HomePage navigate={navigate} />}
                </main>

                {/* Global Footer */}
                <MainFooter navigate={navigate} />

            </div>

        </div>
    );
}

// Mount to DOM
const container = document.getElementById('landing-root');
if (container) {
    const root = createRoot(container);
    root.render(<LandingApp />);
}
