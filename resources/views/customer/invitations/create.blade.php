@extends('layouts.customer')
@section('title', 'Buat Undangan Baru')
@section('page-title', 'Buat Undangan Baru')

@section('content')
<div class="page-header">
    <h1>Pilih Template & Buat Undangan</h1>
    <p>Pilih template yang sesuai, lalu lengkapi data undangan Anda.</p>
</div>

{{-- Wallet Info --}}
@php $wallet = Auth::user()->wallet; @endphp
<div class="card" style="margin-bottom:24px;background:linear-gradient(135deg,rgba(184,105,26,.1),rgba(184,105,26,.03));border-color:rgba(184,105,26,.2);">
    <div class="card-body" style="padding:14px 20px;display:flex;align-items:center;gap:12px;">
        <i data-lucide="wallet" style="width:18px;height:18px;color:var(--brand-400);"></i>
        <span style="font-size:0.85rem;color:var(--text-2);">Saldo dompet Anda:</span>
        <strong style="color:var(--brand-300);font-size:1rem;">Rp {{ number_format($wallet?->balance ?? 0, 0, ',', '.') }}</strong>
        @if(($wallet?->balance ?? 0) < 75000)
        <a href="{{ route('customer.wallet.topup') }}" style="margin-left:auto;" class="btn btn-primary btn-sm">
            <i data-lucide="plus-circle" style="width:13px;height:13px;"></i>
            Top-up Saldo
        </a>
        @endif
    </div>
</div>

{{-- Template Grid --}}
<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:20px;margin-bottom:32px;">
    @foreach($templates as $template)
    <div class="card template-card" data-id="{{ $template->id }}" data-name="{{ $template->name }}" data-price="{{ $template->price }}"
         style="cursor:pointer;transition:transform .2s ease,border-color .2s ease;"
         onclick="selectTemplate({{ $template->id }}, '{{ $template->name }}', {{ $template->price }})">
        {{-- Thumbnail --}}
        <div style="height:160px;background:linear-gradient(135deg,var(--brand-800),var(--surface-4));display:flex;align-items:center;justify-content:center;position:relative;">
            @if($template->thumbnail_url)
                <img src="{{ $template->thumbnail_url }}" alt="{{ $template->name }}" style="width:100%;height:100%;object-fit:cover;">
            @else
                <div style="text-align:center;">
                    <div style="font-family:'Cormorant Garamond',serif;font-size:2.5rem;color:var(--brand-300);opacity:.5;">♡</div>
                    <div style="font-size:0.72rem;color:var(--text-3);margin-top:4px;">Preview Belum Tersedia</div>
                </div>
            @endif
            @if($template->is_premium)
            <span style="position:absolute;top:10px;right:10px;background:linear-gradient(135deg,#f59e0b,#d97706);color:white;font-size:0.65rem;font-weight:700;padding:3px 8px;border-radius:20px;letter-spacing:.04em;">✦ PREMIUM</span>
            @endif
        </div>

        {{-- Info --}}
        <div style="padding:16px;">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:6px;">
                <h3 style="font-size:0.95rem;font-weight:700;color:var(--text-1);">{{ $template->name }}</h3>
                <div style="font-size:0.9rem;font-weight:700;color:var(--brand-300);white-space:nowrap;margin-left:8px;">
                    Rp {{ number_format($template->price, 0, ',', '.') }}
                </div>
            </div>
            <p style="font-size:0.77rem;color:var(--text-3);margin-bottom:10px;line-height:1.5;">{{ $template->description }}</p>
            <div style="font-size:0.7rem;color:var(--text-3);">
                <i data-lucide="clock" style="width:11px;height:11px;vertical-align:middle;"></i>
                Masa aktif {{ $template->active_days }} hari
            </div>

            {{-- Modules --}}
            @if($template->supported_modules)
            <div style="display:flex;flex-wrap:wrap;gap:4px;margin-top:10px;">
                @foreach(array_slice($template->supported_modules, 0, 4) as $module)
                <span style="background:var(--surface-3);color:var(--text-3);font-size:0.62rem;padding:2px 6px;border-radius:4px;">{{ $module }}</span>
                @endforeach
                @if(count($template->supported_modules) > 4)
                <span style="color:var(--text-3);font-size:0.62rem;padding:2px 4px;">+{{ count($template->supported_modules) - 4 }}</span>
                @endif
            </div>
            @endif
            {{-- Action buttons --}}
            <div style="display:flex;gap:8px;margin-top:14px;">
                <a href="{{ route('template.demo', $template->slug) }}" target="_blank" onclick="event.stopPropagation()" class="btn btn-ghost btn-sm" style="flex:1;justify-content:center;font-size:0.75rem;padding:6px 10px;">
                    <i data-lucide="eye" style="width:12px;height:12px;"></i>
                    Demo ↗
                </a>
                <button type="button" class="btn btn-primary btn-sm" style="flex:1;justify-content:center;font-size:0.75rem;padding:6px 10px;">
                    Pilih
                </button>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Purchase Form (hidden until template selected) --}}
<div id="purchase-form-wrap" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,.7);z-index:200;display:none;align-items:center;justify-content:center;padding:20px;">
    <div class="card" style="max-width:480px;width:100%;position:relative;">
        <div class="card-header">
            <span class="card-title" id="form-template-name">Konfirmasi Pembelian</span>
            <button onclick="closePurchaseForm()" style="background:none;border:none;cursor:pointer;color:var(--text-3);">
                <i data-lucide="x" style="width:18px;height:18px;"></i>
            </button>
        </div>
        <div class="card-body" style="padding:20px;">
            <form method="POST" action="{{ route('customer.invitations.store') }}" id="purchase-form">
                @csrf
                <input type="hidden" name="template_id" id="selected-template-id">

                <div style="margin-bottom:16px;">
                    <label style="display:block;font-size:0.8rem;font-weight:600;color:var(--text-2);margin-bottom:6px;">
                        Judul Undangan <span style="color:var(--danger);">*</span>
                    </label>
                    <input type="text" name="title" id="invitation-title"
                           placeholder="Contoh: Pernikahan Rama & Indah"
                           style="width:100%;background:var(--surface-3);border:1px solid var(--border);border-radius:8px;padding:10px 14px;color:var(--text-1);font-size:0.87rem;outline:none;"
                           onfocus="this.style.borderColor='var(--brand-400)'" onblur="this.style.borderColor='var(--border)'"
                           required>
                    <p style="font-size:0.72rem;color:var(--text-3);margin-top:4px;">Judul ini akan digunakan sebagai URL undangan Anda.</p>
                </div>

                <div style="background:var(--surface-3);border-radius:8px;padding:14px;margin-bottom:16px;">
                    <div style="display:flex;justify-content:space-between;font-size:0.82rem;margin-bottom:6px;">
                        <span style="color:var(--text-2);">Harga template</span>
                        <span style="color:var(--text-1);font-weight:600;" id="form-price">Rp 0</span>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:0.82rem;margin-bottom:6px;">
                        <span style="color:var(--text-2);">Saldo Anda</span>
                        <span style="color:var(--text-1);">Rp {{ number_format($wallet?->balance ?? 0, 0, ',', '.') }}</span>
                    </div>
                    <div style="border-top:1px solid var(--border);margin:8px 0;"></div>
                    <div style="display:flex;justify-content:space-between;font-size:0.88rem;font-weight:700;">
                        <span style="color:var(--text-2);">Saldo setelah pembelian</span>
                        <span id="form-remaining" style="color:var(--brand-300);">Rp 0</span>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:11px;">
                    <i data-lucide="shopping-cart" style="width:15px;height:15px;"></i>
                    Konfirmasi & Beli Undangan
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    const walletBalance = {{ $wallet?->balance ?? 0 }};
    let selectedPrice = 0;

    function selectTemplate(id, name, price) {
        document.getElementById('selected-template-id').value = id;
        document.getElementById('form-template-name').textContent = `Beli Template: ${name}`;
        document.getElementById('invitation-title').value = '';
        selectedPrice = price;

        const priceFormatted = 'Rp ' + price.toLocaleString('id-ID');
        const remaining = walletBalance - price;
        document.getElementById('form-price').textContent = priceFormatted;
        document.getElementById('form-remaining').textContent = 'Rp ' + Math.max(0, remaining).toLocaleString('id-ID');
        document.getElementById('form-remaining').style.color = remaining < 0 ? 'var(--danger)' : 'var(--brand-300)';

        const wrap = document.getElementById('purchase-form-wrap');
        wrap.style.display = 'flex';
        lucide.createIcons();
    }

    function closePurchaseForm() {
        document.getElementById('purchase-form-wrap').style.display = 'none';
    }

    // Close on backdrop click
    document.getElementById('purchase-form-wrap').addEventListener('click', function(e) {
        if (e.target === this) closePurchaseForm();
    });
</script>
@endsection
