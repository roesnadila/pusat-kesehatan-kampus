<?php

namespace App\Http\Controllers;

use App\Models\HealthService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $day = trim((string) $request->query('hari', ''));
        $status = trim((string) $request->query('status', ''));

        $services = HealthService::query()
            ->search($search)
            ->forDay($day)
            ->when(
                in_array($status, [HealthService::STATUS_ACTIVE, HealthService::STATUS_INACTIVE], true),
                fn ($query) => $query->where('status', $status)
            )
            ->orderByRaw("CASE WHEN status = 'active' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->paginate(8)
            ->withQueryString();

        $stats = [
            'total' => HealthService::count(),
            'active' => HealthService::active()->count(),
            'staff' => HealthService::query()->distinct('staff_name')->count('staff_name'),
        ];

        $days = config('site.service_days', ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu']);

        return view('pages.services.index', compact('services', 'stats', 'days', 'search', 'day', 'status'));
    }

    public function show(HealthService $healthService): View
    {
        $relatedServices = HealthService::active()
            ->where('id', '!=', $healthService->id)
            ->orderBy('name')
            ->take(3)
            ->get();

        return view('pages.services.show', [
            'service' => $healthService,
            'relatedServices' => $relatedServices,
        ]);
    }
}
