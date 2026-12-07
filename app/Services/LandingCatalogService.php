<?php

namespace App\Services;

use App\Models\Template;
use App\Models\TemplateCategory;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class LandingCatalogService
{
    private const SETTINGS_PATH = 'landing_settings.json';

    public function getDefaultSettings(): array
    {
        return [
            'whatsapp_number'    => '6281234567890',
            'concierge_price'    => 149000,
            'concierge_title'    => 'Paket Terima Jadi (Dibuatkan Admin)',
            'concierge_subtitle' => 'Tidak sempat isi data sendiri? Kirim foto & detail acara via WhatsApp, tim kami buatkan sampai beres + akses Portal PIN untuk sebar WA & pantau RSVP.',
            'diy_title'          => 'Paket Mandiri (Buat Sendiri)',
            'diy_subtitle'       => 'Cocok untuk Anda yang ingin merangkai dan mengedit undangan secara mandiri lewat dashboard kapan saja.',
            'hero_kicker'        => 'Platform Undangan Pernikahan Digital Eksklusif',
        ];
    }

    public function getSettings(): array
    {
        $defaults = $this->getDefaultSettings();
        $disk = Storage::disk('local');

        if (! $disk->exists(self::SETTINGS_PATH)) {
            return $defaults;
        }

        $decoded = json_decode($disk->get(self::SETTINGS_PATH), true);
        if (! is_array($decoded)) {
            return $defaults;
        }

        return array_merge($defaults, $decoded);
    }

    public function saveSettings(array $input): array
    {
        $waDigits = preg_replace('/\D+/', '', (string) ($input['whatsapp_number'] ?? ''));
        if (str_starts_with($waDigits, '0')) {
            $waDigits = '62' . substr($waDigits, 1);
        }
        if ($waDigits === '') {
            $waDigits = $this->getDefaultSettings()['whatsapp_number'];
        }

        $settings = array_merge($this->getSettings(), [
            'whatsapp_number'    => $waDigits,
            'concierge_price'    => max(0, (int) ($input['concierge_price'] ?? 149000)),
            'concierge_title'    => trim((string) ($input['concierge_title'] ?? '')) ?: $this->getDefaultSettings()['concierge_title'],
            'concierge_subtitle' => trim((string) ($input['concierge_subtitle'] ?? '')) ?: $this->getDefaultSettings()['concierge_subtitle'],
            'diy_title'          => trim((string) ($input['diy_title'] ?? '')) ?: $this->getDefaultSettings()['diy_title'],
            'diy_subtitle'       => trim((string) ($input['diy_subtitle'] ?? '')) ?: $this->getDefaultSettings()['diy_subtitle'],
            'hero_kicker'        => trim((string) ($input['hero_kicker'] ?? '')) ?: $this->getDefaultSettings()['hero_kicker'],
        ]);

        Storage::disk('local')->put(
            self::SETTINGS_PATH,
            json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
        );

        return $settings;
    }

    public function getLandingPayload(): array
    {
        $templates = [];
        $categories = [];

        try {
            if (Schema::hasTable('templates')) {
                $templates = Template::with('category.parent')
                    ->where('is_active', true)
                    ->orderBy('id')
                    ->get()
                    ->map(fn (Template $tpl) => $this->formatTemplateForLanding($tpl))
                    ->values()
                    ->all();
            }

            if (Schema::hasTable('template_categories')) {
                $hasHierarchy = Schema::hasColumn('template_categories', 'parent_id')
                    && Schema::hasColumn('template_categories', 'is_active');

                if ($hasHierarchy) {
                    $categories = TemplateCategory::whereNull('parent_id')
                        ->where('is_active', true)
                        ->with(['children' => fn ($q) => $q->where('is_active', true)->orderBy('sort_order')->orderBy('name')])
                        ->orderBy('sort_order')
                        ->orderBy('name')
                        ->get()
                        ->map(fn (TemplateCategory $parent) => [
                            'id'       => $parent->slug,
                            'label'    => $parent->name,
                            'children' => $parent->children->map(fn (TemplateCategory $child) => [
                                'id'    => $child->slug,
                                'label' => $child->name,
                            ])->values()->all(),
                        ])
                        ->values()
                        ->all();
                } else {
                    $categories = TemplateCategory::orderBy('sort_order')
                        ->orderBy('name')
                        ->get()
                        ->map(fn (TemplateCategory $cat) => [
                            'id'       => $cat->slug,
                            'label'    => $cat->name,
                            'children' => [],
                        ])
                        ->values()
                        ->all();
                }
            }
        } catch (\Throwable) {
            $templates = [];
            $categories = [];
        }

        return [
            'templates'  => $templates,
            'categories' => $categories,
            'settings'   => $this->getSettings(),
        ];
    }

    public function formatTemplateForLanding(Template $tpl): array
    {
        $cfg = $tpl->default_config ?? [];
        $slug = $tpl->slug;

        $category = $tpl->category;
        $parent = $category?->parent;

        $categorySlug = $category?->slug ?? 'wedding';
        $parentSlug = $parent?->slug ?? $categorySlug;
        $categoryName = $category?->name ?? 'Koleksi';
        $parentName = $parent?->name ?? $categoryName;
        $categoryLabel = $parent ? "{$parent->name} • {$categoryName}" : $categoryName;

        $badgeTheme = $cfg['badge_theme'] ?? $cfg['landing_category'] ?? match ($slug) {
            'asmaraloka', 'arunika' => 'adat',
            'renjana', 'nilanjana' => 'botanical',
            'gitasmara' => 'classic',
            'khitanan-1', 'khitanan-2' => 'khitanan',
            default => str_starts_with($categorySlug, 'khitanan') || $parentSlug === 'syukuran' ? 'khitanan' : 'modern',
        };

        $svgCoverRel = "images/templates/covers/{$slug}.svg";
        $cover = $cfg['cover']
            ?? (file_exists(public_path($svgCoverRel)) ? '/' . $svgCoverRel : null)
            ?? $tpl->thumbnail_url
            ?? '/images/templates/covers/asmaraloka.svg';

        $primary = $cfg['primary_color'] ?? '#059669';
        $secondary = $cfg['secondary_color'] ?? '#D6A850';
        $tertiary = $cfg['accent_color'] ?? $cfg['accent_sage'] ?? $cfg['accent_rose_gold'] ?? $cfg['bg_cream'] ?? '#FAF8F7';

        $badgeStyles = match ($badgeTheme) {
            'adat'      => ['bg-[#FEF2EE]', 'text-[#991B1B]'],
            'botanical' => ['bg-[#E0F8EF]', 'text-[#065F46]'],
            'classic'   => ['bg-[#FDECE7]', 'text-[#BE123C]'],
            'khitanan'  => ['bg-[#E0F8EF]', 'text-[#065F46]'],
            default     => ['bg-[#FAF8F7]', 'text-[#18181B]'],
        };

        $features = $cfg['features'] ?? ['Split-Screen Desktop', 'Musik Autoplay', 'Studio Kreasi', 'Wedding Photobooth'];
        $demoSlug = file_exists(resource_path("views/templates/{$slug}/index.blade.php")) ? $slug : 'asmaraloka';

        return [
            'id'                 => $slug,
            'name'               => $tpl->name,
            'category'           => $categorySlug,
            'categoryName'       => $categoryName,
            'parentCategory'     => $parentSlug,
            'parentCategoryName' => $parentName,
            'categoryLabel'      => $categoryLabel,
            'series'             => $cfg['series'] ?? ($categoryName ? "{$categoryName} Collection" : 'Ragnala Signature Series'),
            'tag'                => $cfg['tag'] ?? ($tpl->is_premium ? 'Premium Signature' : 'Klasik Elegan'),
            'description'        => $tpl->description ?: 'Desain undangan digital eksklusif dengan Split-Screen Desktop, Studio Kreasi, dan Wedding Photobooth.',
            'cover'              => $cover,
            'badgeBg'            => $badgeStyles[0],
            'badgeText'          => $badgeStyles[1],
            'accent'             => $primary,
            'palette'            => [$primary, $secondary, $tertiary],
            'priceNumeric'       => (int) $tpl->price,
            'price'              => 'Rp ' . number_format((float) $tpl->price, 0, ',', '.'),
            'demoUrl'            => "/demo/{$demoSlug}?to=Bpk.+Budi+Santoso",
            'features'           => array_values(array_filter(array_map('strval', (array) $features))),
        ];
    }
}
