<?php

namespace App\Http\Controllers;

use App\Models\HealthArticle;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('kategori', ''));

        $baseQuery = HealthArticle::published()
            ->with('author')
            ->search($search)
            ->category($category)
            ->latest('published_at')
            ->latest('id');

        $featured = null;
        if ($search === '' && $category === '' && (int) $request->query('page', 1) === 1) {
            $featured = (clone $baseQuery)->first();
        }

        $articles = (clone $baseQuery)
            ->when($featured, fn ($query) => $query->where('id', '!=', $featured->id))
            ->paginate(6)
            ->withQueryString();

        $categories = HealthArticle::published()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        return view('pages.articles.index', compact('articles', 'featured', 'categories', 'search', 'category'));
    }

    public function show(string $slug): View
    {
        $article = HealthArticle::published()
            ->with('author')
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedArticles = HealthArticle::published()
            ->where('id', '!=', $article->id)
            ->orderByRaw('CASE WHEN category = ? THEN 0 ELSE 1 END', [$article->category])
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('pages.articles.show', compact('article', 'relatedArticles'));
    }
}
