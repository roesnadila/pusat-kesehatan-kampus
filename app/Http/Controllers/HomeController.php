<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\HealthArticle;
use App\Models\HealthService;
use App\Models\HeroSlide;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $slides = HeroSlide::active()->orderBy('sort_order')->orderBy('id')->get();
        $featuredServices = HealthService::query()->orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")->orderBy('id')->take(4)->get();
        $latestServices = HealthService::query()->orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")->latest('updated_at')->take(6)->get();
        $latestArticles = HealthArticle::published()->with('author')->latest('published_at')->latest('id')->take(3)->get();
        $facilities = Facility::active()->orderBy('sort_order')->orderBy('id')->take(4)->get();
        $announcements = Announcement::published()->orderByDesc('is_pinned')->latest('published_at')->take(3)->get();

        $stats = [
            'active_services' => HealthService::active()->count(),
            'total_services' => HealthService::count(),
            'published_articles' => HealthArticle::published()->count(),
            'active_facilities' => Facility::active()->count(),
        ];

        return view('pages.home', compact(
            'slides',
            'featuredServices',
            'latestServices',
            'latestArticles',
            'facilities',
            'announcements',
            'stats'
        ));
    }
}
