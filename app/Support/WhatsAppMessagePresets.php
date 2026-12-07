<?php

namespace App\Support;

use App\Models\Invitation;

class WhatsAppMessagePresets
{
    /**
     * All available WhatsApp invitation message presets (general & interfaith).
     *
     * @return array<string, array{key: string, label: string, template: string}>
     */
    public static function all(): array
    {
        return [
            'umum' => [
                'key'      => 'umum',
                'label'    => 'Umum / Formal',
                'template' => "Kepada Yth. {nama},\n\nTanpa mengurangi rasa hormat, perkenankan kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara bahagia kami: *{judul}*.\n\nInformasi lengkap acara & konfirmasi kehadiran dapat diakses melalui tautan berikut:\n{link}\n\nMerupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir serta memberikan doa restu. Terima kasih.",
            ],
            'islam' => [
                'key'      => 'islam',
                'label'    => 'Islam',
                'template' => "Assalamu'alaikum Warahmatullahi Wabarakatuh.\n\nKepada Yth. {nama},\nTanpa mengurangi rasa hormat, dengan memohon rahmat dan ridho Allah SWT, kami bermaksud mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan kami: *{judul}*.\n\nBuka undangan digital & konfirmasi kehadiran di sini:\n{link}\n\nMerupakan suatu kehormatan apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu agar menjadi keluarga sakinah, mawaddah, warahmah.\n\nWassalamu'alaikum Warahmatullahi Wabarakatuh.",
            ],
            'kristen' => [
                'key'      => 'kristen',
                'label'    => 'Kristen',
                'template' => "Shalom, Salam Sejahtera dalam Kasih Tuhan Yesus Kristus.\n\nKepada Yth. {nama},\nDengan penuh sukacita dan syukur kepada Tuhan, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri pemberkatan dan perayaan pernikahan kami: *{judul}*.\n\nInformasi lengkap acara dapat diakses melalui tautan berikut:\n{link}\n\nTerima kasih atas doa restu dan kehadiran Bapak/Ibu/Saudara/i. Tuhan Yesus memberkati.",
            ],
            'katolik' => [
                'key'      => 'katolik',
                'label'    => 'Katolik',
                'template' => "Salam Damai Kristus.\n\nKepada Yth. {nama},\nDengan mengucap syukur kepada Tuhan Yang Maha Kasih, kami mengundang Bapak/Ibu/Saudara/i untuk hadir dan memberikan doa restu pada perayaan Sakramen Perkawinan kami: *{judul}*.\n\nBuka undangan digital di tautan berikut:\n{link}\n\nKehadiran dan doa Anda merupakan anugerah terindah bagi kami. Terima kasih, berkah Dalem.",
            ],
            'hindu' => [
                'key'      => 'hindu',
                'label'    => 'Hindu',
                'template' => "Om Swastyastu.\n\nKepada Yth. {nama},\nAtas Asung Kertha Wara Nugraha Ida Sang Hyang Widhi Wasa / Tuhan Yang Maha Esa, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri upacara Manusa Yadnya (Pawiwahan) kami: *{judul}*.\n\nDetail acara & peta lokasi dapat dilihat melalui tautan berikut:\n{link}\n\nAtas kehadiran dan doa restunya kami ucapkan terima kasih.\nOm Santih, Santih, Santih Om.",
            ],
            'buddha' => [
                'key'      => 'buddha',
                'label'    => 'Buddha',
                'template' => "Namo Buddhaya.\n\nKepada Yth. {nama},\nDengan penuh rasa syukur dan kebahagiaan, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan kami: *{judul}*.\n\nInformasi lengkap & konfirmasi kehadiran dapat dibuka melalui tautan berikut:\n{link}\n\nSemoga segala kebahagiaan menyertai kita semua. Sabbe Satta Bhavantu Sukhitatta. Terima kasih.",
            ],
        ];
    }

    public static function resolveTemplate(Invitation $invitation): string
    {
        $saved = trim((string) ($invitation->custom_config['wa_message_template'] ?? ''));

        if ($saved !== '') {
            return $saved;
        }

        return self::all()['umum']['template'];
    }

    public static function resolvePresetKey(Invitation $invitation): string
    {
        $preset = (string) ($invitation->custom_config['wa_template_preset'] ?? 'umum');

        return array_key_exists($preset, self::all()) || $preset === 'custom'
            ? $preset
            : 'umum';
    }

    /**
     * Persist a custom or preset WhatsApp template onto invitation.custom_config.
     *
     * @return array{wa_message_template: string, wa_template_preset: string}
     */
    public static function saveForInvitation(Invitation $invitation, string $template, ?string $presetKey = null): array
    {
        $cleanTemplate = trim($template);
        $validPresets = array_keys(self::all());
        $resolvedPreset = ($presetKey && in_array($presetKey, $validPresets, true))
            ? $presetKey
            : 'custom';

        $config = $invitation->custom_config ?? [];
        $config['wa_message_template'] = $cleanTemplate;
        $config['wa_template_preset'] = $resolvedPreset;

        $invitation->update(['custom_config' => $config]);

        return [
            'wa_message_template' => $cleanTemplate,
            'wa_template_preset'  => $resolvedPreset,
        ];
    }
}

