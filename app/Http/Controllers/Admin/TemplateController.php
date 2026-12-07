<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Template;
use App\Models\TemplateCategory;
use App\Services\LandingCatalogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TemplateController extends Controller
{
    public function __construct(
        private readonly LandingCatalogService $catalogService
    ) {}

    public function index(): View
    {
        $templates = Template::with('category.parent')
            ->withCount('invitations')
            ->orderByDesc('is_active')
            ->orderBy('id')
            ->get();

        $parentCategories = TemplateCategory::whereNull('parent_id')
            ->with(['children' => fn ($q) => $q->orderBy('sort_order')->orderBy('name')])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $landingSettings = $this->catalogService->getSettings();

        return view('admin.templates.index', compact('templates', 'parentCategories', 'landingSettings'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateTemplate($request);

        $defaultConfig = $this->buildDefaultConfig($request, []);

        Template::create([
            'category_id'       => $validated['category_id'],
            'name'              => $validated['name'],
            'slug'              => Str::slug($validated['slug']),
            'price'             => $validated['price'],
            'active_days'       => $validated['active_days'],
            'description'       => $validated['description'] ?? null,
            'thumbnail_url'     => $validated['thumbnail_url'] ?? null,
            'version'           => '1.0.0',
            'is_active'         => $request->boolean('is_active', true),
            'is_premium'        => $request->boolean('is_premium', true),
            'supported_modules' => ['bride_groom', 'events', 'love_story', 'gallery', 'gifts', 'guests', 'rsvp', 'wishes', 'music', 'video', 'photobooth'],
            'default_config'    => $defaultConfig,
        ]);

        return back()->with('success', "Template \"{$validated['name']}\" berhasil ditambahkan ke katalog.");
    }

    public function update(Request $request, Template $template): RedirectResponse
    {
        $validated = $this->validateTemplate($request, $template);

        $defaultConfig = $this->buildDefaultConfig($request, $template->default_config ?? []);

        $template->update([
            'category_id'    => $validated['category_id'],
            'name'           => $validated['name'],
            'slug'           => Str::slug($validated['slug']),
            'price'          => $validated['price'],
            'active_days'    => $validated['active_days'],
            'description'    => $validated['description'] ?? null,
            'thumbnail_url'  => $validated['thumbnail_url'] ?? $template->thumbnail_url,
            'is_active'      => $request->boolean('is_active'),
            'is_premium'     => $request->boolean('is_premium'),
            'default_config' => $defaultConfig,
        ]);

        return back()->with('success', "Template \"{$template->name}\" berhasil diperbarui dan tersinkron ke landing page.");
    }

    public function toggleActive(Template $template): RedirectResponse
    {
        $template->update(['is_active' => ! $template->is_active]);

        $statusLabel = $template->is_active ? 'diaktifkan' : 'disembunyikan dari landing page';

        return back()->with('success', "Template \"{$template->name}\" berhasil {$statusLabel}.");
    }

    public function updateLandingSettings(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'whatsapp_number'    => ['required', 'string', 'min:8', 'max:25'],
            'concierge_price'    => ['required', 'integer', 'min:0', 'max:50000000'],
            'concierge_title'    => ['required', 'string', 'max:120'],
            'concierge_subtitle' => ['required', 'string', 'max:400'],
            'diy_title'          => ['required', 'string', 'max:120'],
            'diy_subtitle'       => ['required', 'string', 'max:400'],
            'hero_kicker'        => ['required', 'string', 'max:120'],
        ]);

        $this->catalogService->saveSettings($validated);

        return back()->with('success', 'Pengaturan Landing Page & layanan Terima Jadi berhasil diperbarui.');
    }

    private function validateTemplate(Request $request, ?Template $template = null): array
    {
        return $request->validate([
            'category_id'      => ['required', 'exists:template_categories,id'],
            'name'             => ['required', 'string', 'max:100'],
            'slug'             => [
                'required',
                'string',
                'max:80',
                'alpha_dash',
                Rule::unique('templates', 'slug')->ignore($template?->id),
            ],
            'price'            => ['required', 'numeric', 'min:0', 'max:50000000'],
            'active_days'      => ['required', 'integer', 'min:1', 'max:3650'],
            'description'      => ['nullable', 'string', 'max:1000'],
            'thumbnail_url'    => ['nullable', 'string', 'max:255'],
            'landing_category' => ['nullable', 'in:adat,botanical,classic,khitanan,modern'],
            'series'           => ['nullable', 'string', 'max:100'],
            'tag'              => ['nullable', 'string', 'max:80'],
            'primary_color'    => ['nullable', 'string', 'max:20'],
            'secondary_color'  => ['nullable', 'string', 'max:20'],
            'cover'            => ['nullable', 'string', 'max:255'],
            'features_text'    => ['nullable', 'string', 'max:300'],
        ]);
    }

    private function buildDefaultConfig(Request $request, array $existing): array
    {
        $features = collect(explode(',', (string) $request->input('features_text', '')))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();

        $config = $existing;
        unset($config['landing_category'], $config['category_label']);
        if ($request->filled('landing_category')) {
            $config['badge_theme'] = $request->input('landing_category');
        }
        if ($request->filled('series')) {
            $config['series'] = trim((string) $request->input('series'));
        }
        if ($request->filled('tag')) {
            $config['tag'] = trim((string) $request->input('tag'));
        }
        if ($request->filled('primary_color')) {
            $config['primary_color'] = trim((string) $request->input('primary_color'));
        }
        if ($request->filled('secondary_color')) {
            $config['secondary_color'] = trim((string) $request->input('secondary_color'));
        }
        if ($request->filled('cover')) {
            $config['cover'] = trim((string) $request->input('cover'));
        }
        if (! empty($features)) {
            $config['features'] = $features;
        } elseif (empty($config['features'])) {
            $config['features'] = ['Split-Screen Desktop', 'Musik Autoplay', 'Studio Kreasi', 'Wedding Photobooth'];
        }

        return $config;
    }
}

