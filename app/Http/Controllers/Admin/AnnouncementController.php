<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));

        $announcements = Announcement::query()
            ->with('creator')
            ->search($search)
            ->when(
                in_array($status, [Announcement::STATUS_PUBLISHED, Announcement::STATUS_DRAFT], true),
                fn ($query) => $query->where('status', $status)
            )
            ->orderByDesc('is_pinned')
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.announcements.index', compact('announcements', 'search', 'status'));
    }

    public function create(): View
    {
        return view('admin.announcements.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);
        $validated['slug'] = MediaStorage::uniqueSlug(
            Announcement::class,
            ($validated['slug'] ?? null) ?: $validated['title']
        );
        $validated['is_pinned'] = $request->boolean('is_pinned');
        $validated['created_by'] = $request->user()?->id;

        if ($validated['status'] === Announcement::STATUS_PUBLISHED && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        if ($request->hasFile('image')) {
            $validated['image'] = MediaStorage::upload($request->file('image'), 'announcements');
        } else {
            unset($validated['image']);
        }

        Announcement::create($validated);

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function show(Announcement $announcement): View
    {
        $announcement->load('creator');

        return view('admin.announcements.show', compact('announcement'));
    }

    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.edit', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $validated = $this->validateData($request, $announcement->id);
        $validated['slug'] = MediaStorage::uniqueSlug(
            Announcement::class,
            ($validated['slug'] ?? null) ?: $validated['title'],
            $announcement->id
        );
        $validated['is_pinned'] = $request->boolean('is_pinned');

        if ($validated['status'] === Announcement::STATUS_PUBLISHED && empty($validated['published_at'])) {
            $validated['published_at'] = $announcement->published_at ?? now();
        }

        if ($request->boolean('remove_image')) {
            MediaStorage::delete($announcement->image);
            $validated['image'] = null;
        }

        if ($request->hasFile('image')) {
            MediaStorage::delete($announcement->image);
            $validated['image'] = MediaStorage::upload($request->file('image'), 'announcements');
        } elseif (! $request->boolean('remove_image')) {
            unset($validated['image']);
        }

        unset($validated['remove_image']);
        $announcement->update($validated);

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        MediaStorage::delete($announcement->image);
        $announcement->delete();

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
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
                Rule::unique('announcements', 'slug')->ignore($ignoreId),
            ],
            'summary' => ['nullable', 'string', 'max:400'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'is_pinned' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'status' => ['required', Rule::in([Announcement::STATUS_DRAFT, Announcement::STATUS_PUBLISHED])],
        ], [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'slug.unique' => 'Slug pengumuman sudah digunakan.',
            'content.required' => 'Isi pengumuman wajib diisi.',
            'image.image' => 'Lampiran harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }
}
