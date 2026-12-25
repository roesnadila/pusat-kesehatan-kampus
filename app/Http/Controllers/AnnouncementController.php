<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $announcements = Announcement::published()
            ->with('creator')
            ->search($search)
            ->orderByDesc('is_pinned')
            ->latest('published_at')
            ->latest('id')
            ->paginate(6)
            ->withQueryString();

        return view('pages.announcements.index', compact('announcements', 'search'));
    }

    public function show(string $slug): View
    {
        $announcement = Announcement::published()
            ->with('creator')
            ->where('slug', $slug)
            ->firstOrFail();

        $latestAnnouncements = Announcement::published()
            ->where('id', '!=', $announcement->id)
            ->orderByDesc('is_pinned')
            ->latest('published_at')
            ->take(4)
            ->get();

        return view('pages.announcements.show', compact('announcement', 'latestAnnouncements'));
    }
}
