<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Facility;
use App\Models\HealthArticle;
use App\Models\HeroSlide;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MediaController extends Controller
{
    public function index(): View
    {
        $items = collect();

        foreach (HealthArticle::query()->whereNotNull('image')->get() as $article) {
            $items->push([
                'module' => 'Artikel Kesehatan',
                'title' => $article->title,
                'path' => $article->image,
                'url' => $article->image_url,
                'managed' => MediaStorage::isManagedUpload($article->image),
                'model' => 'article',
                'id' => $article->id,
                'edit_url' => route('admin.articles.edit', $article),
            ]);
        }

        foreach (Facility::query()->whereNotNull('image')->get() as $facility) {
            $items->push([
                'module' => 'Fasilitas',
                'title' => $facility->name,
                'path' => $facility->image,
                'url' => $facility->image_url,
                'managed' => MediaStorage::isManagedUpload($facility->image),
                'model' => 'facility',
                'id' => $facility->id,
                'edit_url' => route('admin.facilities.edit', $facility),
            ]);
        }

        foreach (Announcement::query()->whereNotNull('image')->get() as $announcement) {
            $items->push([
                'module' => 'Pengumuman',
                'title' => $announcement->title,
                'path' => $announcement->image,
                'url' => $announcement->image_url,
                'managed' => MediaStorage::isManagedUpload($announcement->image),
                'model' => 'announcement',
                'id' => $announcement->id,
                'edit_url' => route('admin.announcements.edit', $announcement),
            ]);
        }

        foreach (HeroSlide::query()->whereNotNull('image')->get() as $slide) {
            $items->push([
                'module' => 'Hero Slide',
                'title' => $slide->title,
                'path' => $slide->image,
                'url' => $slide->image_url,
                'managed' => MediaStorage::isManagedUpload($slide->image),
                'model' => 'hero_slide',
                'id' => $slide->id,
                'edit_url' => route('admin.hero-slides.edit', $slide),
            ]);
        }

        $diskName = MediaStorage::disk();

        return view('admin.media.index', compact('items', 'diskName'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'model' => ['required', 'in:article,facility,announcement,hero_slide'],
            'id' => ['required', 'integer'],
        ]);

        $record = match ($data['model']) {
            'article' => HealthArticle::findOrFail($data['id']),
            'facility' => Facility::findOrFail($data['id']),
            'announcement' => Announcement::findOrFail($data['id']),
            'hero_slide' => HeroSlide::findOrFail($data['id']),
        };

        MediaStorage::delete($record->image);
        $record->image = null;
        $record->save();

        return back()->with('success', 'Gambar berhasil dilepas dari konten dan file unggahan dihapus dari storage.');
    }
}
