<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FacilityController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $facilities = Facility::query()
            ->search($search)
            ->orderBy('sort_order')
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.facilities.index', compact('facilities', 'search'));
    }

    public function create(): View
    {
        return view('admin.facilities.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);
        $validated['slug'] = MediaStorage::uniqueSlug(
            Facility::class,
            ($validated['slug'] ?? null) ?: $validated['name']
        );
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

        if ($request->hasFile('image')) {
            $validated['image'] = MediaStorage::upload($request->file('image'), 'facilities');
        } else {
            unset($validated['image']);
        }

        Facility::create($validated);

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Data fasilitas berhasil ditambahkan.');
    }

    public function show(Facility $facility): View
    {
        return view('admin.facilities.show', compact('facility'));
    }

    public function edit(Facility $facility): View
    {
        return view('admin.facilities.edit', compact('facility'));
    }

    public function update(Request $request, Facility $facility): RedirectResponse
    {
        $validated = $this->validateData($request, $facility->id);
        $validated['slug'] = MediaStorage::uniqueSlug(
            Facility::class,
            ($validated['slug'] ?? null) ?: $validated['name'],
            $facility->id
        );
        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);

        if ($request->boolean('remove_image')) {
            MediaStorage::delete($facility->image);
            $validated['image'] = null;
        }

        if ($request->hasFile('image')) {
            MediaStorage::delete($facility->image);
            $validated['image'] = MediaStorage::upload($request->file('image'), 'facilities');
        } elseif (! $request->boolean('remove_image')) {
            unset($validated['image']);
        }

        unset($validated['remove_image']);
        $facility->update($validated);

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Data fasilitas berhasil diperbarui.');
    }

    public function destroy(Facility $facility): RedirectResponse
    {
        MediaStorage::delete($facility->image);
        $facility->delete();

        return redirect()
            ->route('admin.facilities.index')
            ->with('success', 'Data fasilitas berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateData(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'slug' => [
                'nullable',
                'string',
                'max:180',
                'alpha_dash',
                Rule::unique('facilities', 'slug')->ignore($ignoreId),
            ],
            'description' => ['required', 'string'],
            'location' => ['nullable', 'string', 'max:150'],
            'capacity' => ['nullable', 'string', 'max:80'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama fasilitas wajib diisi.',
            'slug.unique' => 'Slug fasilitas sudah digunakan.',
            'description.required' => 'Deskripsi fasilitas wajib diisi.',
            'image.image' => 'Foto harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ]);
    }
}
