@props([
    'invitation',
    'saveUrl',
])

@php
    $presets = \App\Support\WhatsAppMessagePresets::all();
    $currentTemplate = \App\Support\WhatsAppMessagePresets::resolveTemplate($invitation);
    $currentPreset = \App\Support\WhatsAppMessagePresets::resolvePresetKey($invitation);
@endphp

<div style="background:#faf8f7;border:1px solid #EFE6E1;border-radius:18px;padding:16px 18px;margin-bottom:18px;">
    <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:10px;">
        <div>
            <div style="font-size:.88rem;font-weight:800;color:#18181B;">Format Pesan Undangan WhatsApp</div>
            <div style="font-size:.75rem;color:#71717A;margin-top:2px;">
                Pilih template atau ubah teks sesuka hati. Variabel otomatis:
                <code style="background:#E1F8F0;color:#065F46;padding:1px 6px;border-radius:5px;">{nama}</code>
                <code style="background:#E1F8F0;color:#065F46;padding:1px 6px;border-radius:5px;">{judul}</code>
                <code style="background:#E1F8F0;color:#065F46;padding:1px 6px;border-radius:5px;">{link}</code>
            </div>
        </div>
        <button type="button" id="btnSaveWaTemplate"
                onclick="saveWaTemplateConfig(this)"
                style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border-radius:999px;border:none;background:#059669;color:#fff;font-weight:700;font-size:.78rem;cursor:pointer;font-family:inherit;">
            <span>Simpan Format Pesan</span>
        </button>
    </div>

    <div style="display:flex;gap:6px;flex-wrap:wrap;margin-bottom:12px;" id="waPresetButtons">
        @foreach($presets as $key => $preset)
            @php $isActive = $currentPreset === $key; @endphp
            <button type="button"
                    class="wa-preset-pill"
                    data-preset-key="{{ $key }}"
                    data-active="{{ $isActive ? '1' : '0' }}"
                    onclick="applyWaPreset('{{ $key }}')"
                    style="padding:6px 12px;border-radius:999px;font-size:.76rem;font-weight:700;cursor:pointer;font-family:inherit;transition:all .15s;border:1px solid {{ $isActive ? '#059669' : '#E4E4E7' }};background:{{ $isActive ? '#059669' : '#FFFFFF' }};color:{{ $isActive ? '#FFFFFF' : '#3F3F46' }};">
                {{ $preset['label'] }}
            </button>
        @endforeach
    </div>

    <input type="hidden" id="waTemplatePreset" value="{{ $currentPreset }}">
    <textarea id="waTemplateText" rows="5"
              oninput="document.getElementById('waTemplatePreset').value = 'custom'; updateWaPresetPillStyles('custom');"
              style="width:100%;padding:11px 13px;border-radius:12px;border:1px solid #E4E4E7;background:#FFFFFF;color:#18181B;font-size:.83rem;line-height:1.5;font-family:inherit;resize:vertical;">{{ $currentTemplate }}</textarea>
</div>

<script>
    window.WA_PRESETS = @json($presets);
    window.WA_INVITATION_TITLE = @json($invitation->title);
    window.WA_TEMPLATE_SAVE_URL = @json($saveUrl);

    window.updateWaPresetPillStyles = function (activeKey) {
        document.querySelectorAll('.wa-preset-pill').forEach((btn) => {
            const isMatch = btn.dataset.presetKey === activeKey;
            btn.dataset.active = isMatch ? '1' : '0';
            btn.style.background = isMatch ? '#059669' : '#FFFFFF';
            btn.style.borderColor = isMatch ? '#059669' : '#E4E4E7';
            btn.style.color = isMatch ? '#FFFFFF' : '#3F3F46';
        });
    };

    window.applyWaPreset = function (key) {
        const preset = window.WA_PRESETS[key];
        if (!preset) return;
        const textarea = document.getElementById('waTemplateText');
        const hiddenPreset = document.getElementById('waTemplatePreset');
        if (textarea) textarea.value = preset.template;
        if (hiddenPreset) hiddenPreset.value = key;
        window.updateWaPresetPillStyles(key);
        if (typeof showToast === 'function') {
            showToast('Template "' + preset.label + '" dimuat. Klik Simpan jika ingin menjadikan default.');
        }
    };

    window.normalizeCustomWaPhone = function (raw) {
        let digits = String(raw || '').replace(/\D+/g, '');
        if (!digits) return '';
        if (digits.startsWith('0')) digits = '62' + digits.slice(1);
        return digits;
    };

    window.buildCustomWaMessage = function (guestName, guestLink) {
        const tpl = document.getElementById('waTemplateText')?.value || '{nama} - {link}';
        return tpl
            .replaceAll('{nama}', guestName || 'Tamu Undangan')
            .replaceAll('{judul}', window.WA_INVITATION_TITLE || '')
            .replaceAll('{link}', guestLink || '');
    };

    window.copyCustomGuestWaMessage = async function (guestName, guestLink) {
        const msg = window.buildCustomWaMessage(guestName, guestLink);
        try {
            await navigator.clipboard.writeText(msg);
            if (typeof showToast === 'function') {
                showToast('Pesan WhatsApp untuk ' + guestName + ' disalin!');
            }
        } catch (e) {
            alert('Gagal menyalin otomatis. Silakan gunakan tombol Kirim WA.');
        }
    };

    window.openCustomGuestWa = function (guestName, phone, guestLink) {
        const msg = window.buildCustomWaMessage(guestName, guestLink);
        const normalized = window.normalizeCustomWaPhone(phone);
        const target = normalized
            ? `https://wa.me/${normalized}?text=${encodeURIComponent(msg)}`
            : `https://wa.me/?text=${encodeURIComponent(msg)}`;
        window.open(target, '_blank', 'noopener,noreferrer');
    };

    window.saveWaTemplateConfig = async function (btn) {
        const textarea = document.getElementById('waTemplateText');
        const presetInput = document.getElementById('waTemplatePreset');
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content || (typeof CSRF_TOKEN !== 'undefined' ? CSRF_TOKEN : '');
        if (!textarea) return;

        if (btn) btn.disabled = true;
        try {
            const res = await fetch(window.WA_TEMPLATE_SAVE_URL, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    wa_message_template: textarea.value,
                    wa_template_preset: presetInput ? presetInput.value : 'custom',
                }),
            });
            const data = await res.json();
            if (res.ok && data.success) {
                if (typeof showToast === 'function') showToast(data.message);
            } else {
                const err = data?.errors ? Object.values(data.errors).flat()[0] : null;
                if (typeof showToast === 'function') showToast(err || data.message || 'Gagal menyimpan format pesan.', true);
            }
        } catch (e) {
            if (typeof showToast === 'function') showToast('Terjadi kesalahan saat menyimpan format pesan.', true);
        } finally {
            if (btn) btn.disabled = false;
        }
    };
</script>

