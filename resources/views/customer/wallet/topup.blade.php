@extends('layouts.customer')
@section('title', 'Top-up Saldo')
@section('page-title', 'Top-up Saldo')

@section('content')
<div style="max-width:540px;">
    <div class="page-header">
        <h1>Top-up Saldo Dompet</h1>
        <p>Upload bukti transfer untuk menambah saldo dompet Anda.</p>
    </div>

    <div class="card">
        <div class="card-header">
            <span class="card-title">
                <i data-lucide="arrow-up-circle" style="width:15px;height:15px;vertical-align:middle;margin-right:6px;"></i>
                Form Pengajuan Top-up
            </span>
        </div>
        <div class="card-body" style="padding:24px;">

            {{-- Rekening Info --}}
            <div style="background:linear-gradient(135deg,rgba(184,105,26,.12),rgba(184,105,26,.04));border:1px solid rgba(184,105,26,.2);border-radius:10px;padding:16px;margin-bottom:20px;">
                <div style="font-size:0.78rem;font-weight:700;color:var(--brand-300);text-transform:uppercase;letter-spacing:.05em;margin-bottom:10px;">
                    Rekening Tujuan Transfer
                </div>
                <div style="font-size:0.87rem;color:var(--text-1);font-weight:600;margin-bottom:4px;">Bank BCA</div>
                <div style="font-size:1rem;font-weight:800;color:var(--text-1);letter-spacing:.1em;margin-bottom:2px;">1234 5678 901</div>
                <div style="font-size:0.82rem;color:var(--text-2);">a.n. Gempita Invitation Digital</div>
            </div>

            <form method="POST" action="{{ route('customer.wallet.topup.store') }}" enctype="multipart/form-data">
                @csrf

                {{-- Amount --}}
                <div style="margin-bottom:18px;">
                    <label style="display:block;font-size:0.8rem;font-weight:600;color:var(--text-2);margin-bottom:6px;">
                        Jumlah Transfer (Rp) <span style="color:var(--danger);">*</span>
                    </label>
                    <div style="position:relative;">
                        <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);font-size:0.87rem;color:var(--text-3);">Rp</span>
                        <input type="number" name="amount" value="{{ old('amount') }}"
                               min="10000" max="10000000" step="1000"
                               placeholder="100000"
                               style="width:100%;background:var(--surface-3);border:1px solid var(--border);border-radius:8px;padding:10px 14px 10px 36px;color:var(--text-1);font-size:0.87rem;outline:none;"
                               onfocus="this.style.borderColor='var(--brand-400)'" onblur="this.style.borderColor='var(--border)'"
                               required>
                    </div>
                    <p style="font-size:0.72rem;color:var(--text-3);margin-top:4px;">Minimum Rp 10.000 — Maksimum Rp 10.000.000</p>
                    @error('amount')<p style="font-size:0.75rem;color:var(--danger);margin-top:4px;">{{ $message }}</p>@enderror
                </div>

                {{-- Proof Upload --}}
                <div style="margin-bottom:20px;">
                    <label style="display:block;font-size:0.8rem;font-weight:600;color:var(--text-2);margin-bottom:6px;">
                        Bukti Transfer <span style="color:var(--danger);">*</span>
                    </label>
                    <label for="proof-upload" style="display:flex;flex-direction:column;align-items:center;justify-content:center;gap:8px;padding:28px;border:2px dashed var(--border);border-radius:10px;cursor:pointer;transition:border-color .2s;background:var(--surface-3);"
                           ondragover="event.preventDefault();this.style.borderColor='var(--brand-400)'"
                           ondrop="handleDrop(event)"
                           id="upload-label">
                        <i data-lucide="upload-cloud" style="width:28px;height:28px;color:var(--text-3);"></i>
                        <div style="text-align:center;">
                            <div style="font-size:0.85rem;font-weight:600;color:var(--text-2);" id="upload-text">Klik atau seret file di sini</div>
                            <div style="font-size:0.72rem;color:var(--text-3);">JPG, PNG, WEBP — Maks. 3MB</div>
                        </div>
                    </label>
                    <input type="file" name="proof_image" id="proof-upload" accept=".jpg,.jpeg,.png,.webp" required
                           style="display:none;" onchange="previewFile(this)">
                    <div id="img-preview" style="display:none;margin-top:10px;border-radius:8px;overflow:hidden;">
                        <img id="preview-img" src="" alt="Preview" style="width:100%;max-height:200px;object-fit:contain;background:var(--surface-3);border-radius:8px;">
                    </div>
                    @error('proof_image')<p style="font-size:0.75rem;color:var(--danger);margin-top:4px;">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px;">
                    <i data-lucide="send" style="width:15px;height:15px;"></i>
                    Kirim Permintaan Top-up
                </button>
            </form>
        </div>
    </div>

    <div style="margin-top:14px;padding:12px 16px;background:rgba(245,158,11,.08);border:1px solid rgba(245,158,11,.15);border-radius:10px;font-size:0.78rem;color:#fbbf24;display:flex;gap:8px;align-items:flex-start;">
        <i data-lucide="alert-triangle" style="width:14px;height:14px;flex-shrink:0;margin-top:1px;"></i>
        <span>Verifikasi dilakukan oleh admin. Saldo akan ditambahkan dalam 1×24 jam hari kerja setelah verifikasi disetujui.</span>
    </div>
</div>

<script>
    function previewFile(input) {
        const file = input.files[0];
        if (file) {
            document.getElementById('upload-text').textContent = file.name;
            const reader = new FileReader();
            reader.onload = e => {
                document.getElementById('preview-img').src = e.target.result;
                document.getElementById('img-preview').style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    }
    function handleDrop(e) {
        e.preventDefault();
        const dt = e.dataTransfer;
        const file = dt.files[0];
        if (file) {
            const input = document.getElementById('proof-upload');
            input.files = dt.files;
            previewFile(input);
        }
    }
    lucide.createIcons();
</script>
@endsection
