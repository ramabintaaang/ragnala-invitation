<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TemplateCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TemplateCategoryController extends Controller
{
    public function index(): View
    {
        $parentCategories = TemplateCategory::whereNull('parent_id')
            ->with(['children' => fn ($q) => $q->withCount('templates')->orderBy('sort_order')->orderBy('name')])
            ->withCount('templates')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $parentOptions = TemplateCategory::whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $totalCategories = TemplateCategory::count();

        return view('admin.categories.index', compact('parentCategories', 'parentOptions', 'totalCategories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateCategory($request);
        $slug = $this->resolveSlug($validated['slug'] ?? null, $validated['name']);

        TemplateCategory::create([
            'parent_id'   => $validated['parent_id'] ?? null,
            'name'        => trim($validated['name']),
            'slug'        => $slug,
            'description' => $validated['description'] ?? null,
            'sort_order'  => (int) ($validated['sort_order'] ?? 0),
            'is_active'   => $request->boolean('is_active', true),
        ]);

        return back()->with('success', "Kategori \"{$validated['name']}\" berhasil ditambahkan.");
    }

    public function update(Request $request, TemplateCategory $category): RedirectResponse
    {
        $validated = $this->validateCategory($request, $category);
        $parentId = $validated['parent_id'] ?? null;

        if ($parentId && (int) $parentId === (int) $category->id) {
            return back()->withErrors(['parent_id' => 'Kategori tidak boleh menjadi induk dari dirinya sendiri.']);
        }

        if ($parentId && $category->children()->exists()) {
            return back()->withErrors(['parent_id' => 'Kategori yang sudah memiliki sub-kategori tidak dapat dijadikan sub-kategori.']);
        }

        $slug = $this->resolveSlug($validated['slug'] ?? null, $validated['name'], $category->id);

        $category->update([
            'parent_id'   => $parentId,
            'name'        => trim($validated['name']),
            'slug'        => $slug,
            'description' => $validated['description'] ?? null,
            'sort_order'  => (int) ($validated['sort_order'] ?? 0),
            'is_active'   => $request->boolean('is_active'),
        ]);

        return back()->with('success', "Kategori \"{$category->name}\" berhasil diperbarui.");
    }

    public function toggleActive(TemplateCategory $category): RedirectResponse
    {
        $category->update(['is_active' => ! $category->is_active]);

        $status = $category->is_active ? 'diaktifkan di /template' : 'disembunyikan dari /template';

        return back()->with('success', "Kategori \"{$category->name}\" berhasil {$status}.");
    }

    public function destroy(TemplateCategory $category): RedirectResponse
    {
        if ($category->children()->exists()) {
            return back()->withErrors(['delete' => "Kategori \"{$category->name}\" masih memiliki sub-kategori. Hapus atau pindahkan sub-kategori terlebih dahulu."]);
        }

        if ($category->templates()->exists()) {
            return back()->withErrors(['delete' => "Kategori \"{$category->name}\" masih dipakai oleh template. Pindahkan template ke kategori lain terlebih dahulu."]);
        }

        $name = $category->name;
        $category->delete();

        return back()->with('success', "Kategori \"{$name}\" berhasil dihapus.");
    }

    private function validateCategory(Request $request, ?TemplateCategory $category = null): array
    {
        return $request->validate([
            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('template_categories', 'id')->where(fn ($q) => $q->whereNull('parent_id')),
            ],
            'name'        => ['required', 'string', 'max:100'],
            'slug'        => [
                'nullable',
                'string',
                'max:100',
                'alpha_dash',
                Rule::unique('template_categories', 'slug')->ignore($category?->id),
            ],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order'  => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);
    }

    private function resolveSlug(?string $rawSlug, string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($rawSlug ?: $name) ?: 'kategori';
        $slug = $base;
        $counter = 2;

        while (
            TemplateCategory::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}

