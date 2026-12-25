<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\HealthArticle;
use App\Models\HealthService;
use App\Models\HeroSlide;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'services_total' => HealthService::count(),
            'services_active' => HealthService::active()->count(),
            'services_inactive' => HealthService::where('status', HealthService::STATUS_INACTIVE)->count(),
            'articles_total' => HealthArticle::count(),
            'articles_published' => HealthArticle::where('status', HealthArticle::STATUS_PUBLISHED)->count(),
            'articles_draft' => HealthArticle::where('status', HealthArticle::STATUS_DRAFT)->count(),
            'announcements_published' => Announcement::where('status', Announcement::STATUS_PUBLISHED)->count(),
            'facilities_total' => Facility::count(),
            'hero_slides_total' => HeroSlide::count(),
            'users_total' => User::count(),
        ];

        $categoryBreakdown = HealthArticle::query()
            ->select('category', DB::raw('COUNT(*) as total'))
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        $latestServices = HealthService::query()
            ->latest('updated_at')
            ->take(6)
            ->get();

        $latestArticles = HealthArticle::query()
            ->with('author')
            ->latest('updated_at')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'categoryBreakdown', 'latestServices', 'latestArticles'));
    }
}
