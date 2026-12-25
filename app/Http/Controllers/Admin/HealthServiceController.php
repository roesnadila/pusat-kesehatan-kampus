<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HealthService;
use App\Support\MediaStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HealthServiceController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));
        $day = trim((string) $request->query('hari', ''));

        $services = HealthService::query()
            ->with('creator')
            ->search($search)
            ->forDay($day)
            ->when(
                in_array($status, [HealthService::STATUS_ACTIVE, HealthService::STATUS_INACTIVE], true),
                fn ($query) => $query->where('status', $status)
            )
            ->latest('updated_at')
            ->paginate(10)
            ->withQueryString();

        $days = config('site.service_days', []);

        return view('admin.services.index', compact('services', 'search', 'status', 'day', 'days'));
    }

    public function create(): View
    {
        return view('admin.services.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateData($request);
        $validated['slug'] = MediaStorage::uniqueSlug(
            HealthService::class,
            ($validated['slug'] ?? null) ?: $validated['name']
        );
        $validated['created_by'] = $request->user()?->id;

        HealthService::create($validated);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Jadwal layanan kesehatan berhasil ditambahkan.');
    }

    public function show(HealthService $healthService): View
    {
        $healthService->load('creator');

        return view('admin.services.show', ['service' => $healthService]);
    }

    public function edit(HealthService $healthService): View
    {
        return view('admin.services.edit', ['service' => $healthService]);
    }

    public function update(Request $request, HealthService $healthService): RedirectResponse
    {
        $validated = $this->validateData($request, $healthService->id);
        $validated['slug'] = MediaStorage::uniqueSlug(
            HealthService::class,
            ($validated['slug'] ?? null) ?: $validated['name'],
            $healthService->id
        );

        $healthService->update($validated);

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Jadwal layanan kesehatan berhasil diperbarui.');
    }

    public function destroy(HealthService $healthService): RedirectResponse
    {
        $healthService->delete();

        return redirect()
            ->route('admin.services.index')
            ->with('success', 'Jadwal layanan kesehatan berhasil dihapus.');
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
                Rule::unique('health_services', 'slug')->ignore($ignoreId),
            ],
            'description' => ['required', 'string'],
            'staff_name' => ['required', 'string', 'max:120'],
            'staff_role' => ['nullable', 'string', 'max:100'],
            'service_day' => ['required', 'string', 'max:100'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'location' => ['required', 'string', 'max:150'],
            'extension' => ['nullable', 'string', 'max:30'],
            'status' => ['required', Rule::in([HealthService::STATUS_ACTIVE, HealthService::STATUS_INACTIVE])],
        ], [
            'name.required' => 'Nama layanan wajib diisi.',
            'slug.unique' => 'Slug layanan sudah digunakan.',
            'slug.alpha_dash' => 'Slug hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'description.required' => 'Keterangan layanan wajib diisi.',
            'staff_name.required' => 'Nama dokter atau petugas kesehatan wajib diisi.',
            'service_day.required' => 'Hari pelayanan wajib diisi.',
            'start_time.required' => 'Jam mulai wajib diisi.',
            'end_time.required' => 'Jam selesai wajib diisi.',
            'end_time.after' => 'Jam selesai harus lebih akhir dari jam mulai.',
            'location.required' => 'Lokasi pelayanan wajib diisi.',
            'status.in' => 'Status layanan tidak valid.',
        ]);
    }
}
