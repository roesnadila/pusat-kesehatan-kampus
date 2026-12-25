<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HealthArticle;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HealthArticleController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));
        $category = trim((string) $request->query('kategori', ''));

        $articles = HealthArticle::query()
            ->with('author')
            ->search($search)
            ->category($category)
            ->when(
                in_array($status, [HealthArticle::STATUS_PUBLISHED, HealthArticle::STATUS_DRAFT], true),
                fn ($query) => $query->where('status', $status)
            )
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        $categories = config('site.article_categories', []);

        return view('admin.articles.index', compact('articles', 'search', 'status', 'category', 'categories'));
    }

    public function create(): View
    {
        $categories = config('site.article_categories', []);

        return view('admin.articles.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);
        $validated['slug'] = MediaStorage::uniqueSlug(
            HealthArticle::class,
            ($validated['slug'] ?? null) ?: $validated['title']
        );
        $validated['author_id'] = $request->user()?->id;

        if ($validated['status'] === HealthArticle::STATUS_PUBLISHED && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        if ($request->hasFile('image')) {
            $validated['image'] = MediaStorage::upload($request->file('image'), 'articles');
        } else {
            unset($validated['image']);
        }

        HealthArticle::create($validated);

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel kesehatan berhasil ditambahkan.');
    }

    public function show(HealthArticle $healthArticle): View
    {
        $healthArticle->load('author');

        return view('admin.articles.show', ['article' => $healthArticle]);
    }

    public function edit(HealthArticle $healthArticle): View
    {
        $categories = config('site.article_categories', []);

        return view('admin.articles.edit', [
            'article' => $healthArticle,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, HealthArticle $healthArticle): RedirectResponse
    {
        $validated = $this->validateData($request, $healthArticle->id);
        $validated['slug'] = MediaStorage::uniqueSlug(
            HealthArticle::class,
            ($validated['slug'] ?? null) ?: $validated['title'],
            $healthArticle->id
        );

        if ($validated['status'] === HealthArticle::STATUS_PUBLISHED && empty($validated['published_at'])) {
            $validated['published_at'] = $healthArticle->published_at ?? now();
        }

        if ($request->boolean('remove_image')) {
            MediaStorage::delete($healthArticle->image);
            $validated['image'] = null;
        }

        if ($request->hasFile('image')) {
            MediaStorage::delete($healthArticle->image);
            $validated['image'] = MediaStorage::upload($request->file('image'), 'articles');
        } else {
            if (! $request->boolean('remove_image')) {
                unset($validated['image']);
            }
        }

        unset($validated['remove_image']);
        $healthArticle->update($validated);

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel kesehatan berhasil diperbarui.');
    }

    public function destroy(HealthArticle $healthArticle): RedirectResponse
    {
        MediaStorage::delete($healthArticle->image);
        $healthArticle->delete();

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel kesehatan berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => [
                'nullable',
                'string',
                'max:220',
                'alpha_dash',
                Rule::unique('health_articles', 'slug')->ignore($ignoreId),
            ],
            'category' => ['required', 'string', 'max:80'],
            'excerpt' => ['required', 'string', 'max:500'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'status' => ['required', Rule::in([HealthArticle::STATUS_DRAFT, HealthArticle::STATUS_PUBLISHED])],
        ], [
            'title.required' => 'Judul artikel wajib diisi.',
            'slug.unique' => 'Slug artikel sudah digunakan.',
            'category.required' => 'Kategori artikel wajib dipilih atau diisi.',
            'excerpt.required' => 'Ringkasan artikel wajib diisi.',
            'content.required' => 'Isi artikel wajib diisi.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'status.in' => 'Status artikel tidak valid.',
        ]);
    }
}
