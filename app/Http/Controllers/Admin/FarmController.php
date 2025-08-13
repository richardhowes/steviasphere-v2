<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Domain\Farming\Services\FarmService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class FarmController extends Controller
{
    public function __construct(
        private FarmService $farmService
    ) {}

    /**
     * Display listing of farms
     */
    public function index(Request $request): Response
    {
        $filters = $request->only(['search', 'status']);
        
        // Calculate stats
        $stats = [
            'total_farms' => \App\Domain\Farming\Models\Farm::count(),
            'active_farms' => \App\Domain\Farming\Models\Farm::where('status', 'active')->count(),
            'total_area' => \App\Domain\Farming\Models\Farm::sum('total_area'),
            'cultivable_area' => \App\Domain\Farming\Models\Farm::sum('cultivable_area'),
            'total_fields' => \App\Domain\Farming\Models\Field::count(),
            'recent_harvests' => \App\Domain\Farming\Models\HarvestBatch::where('harvest_date', '>=', now()->subDays(30))->count(),
        ];
        
        return Inertia::render('admin/farms/Index', [
            'farms' => $this->farmService->getFarmsWithStats($filters),
            'filters' => $filters,
            'stats' => $stats,
        ]);
    }

    /**
     * Show farm creation form
     */
    public function create(): Response
    {
        return Inertia::render('admin/farms/Create', [
            'users' => \App\Models\User::select('id', 'name', 'email')
                ->orderBy('name')
                ->get(),
        ]);
    }

    /**
     * Store a new farm
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:50|unique:farms',
            'owner_id' => 'required|exists:users,id',
            'location' => 'required|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'total_area' => 'required|numeric|min:0',
            'cultivable_area' => 'required|numeric|min:0',
            'contact_person' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'contact_email' => 'nullable|email',
            'notes' => 'nullable|string',
        ]);

        $farm = $this->farmService->createFarm($validated);

        return redirect()->route('admin.farms.show', $farm->id)
            ->with('success', 'Farm created successfully');
    }

    /**
     * Display farm details
     */
    public function show(int $id): Response
    {
        return Inertia::render('admin/farms/Show', [
            'farmData' => $this->farmService->getFarmDetails($id),
        ]);
    }

    /**
     * Show farm edit form
     */
    public function edit(int $id): Response
    {
        $farmData = $this->farmService->getFarmDetails($id);
        
        return Inertia::render('admin/farms/Edit', [
            'farm' => $farmData['farm'],
        ]);
    }

    /**
     * Update farm information
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'total_area' => 'required|numeric|min:0',
            'cultivable_area' => 'required|numeric|min:0',
            'status' => 'required|in:active,inactive,suspended',
            'contact_person' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'contact_email' => 'nullable|email',
            'notes' => 'nullable|string',
        ]);

        $this->farmService->updateFarm($id, $validated);

        return redirect()->route('admin.farms.show', $id)
            ->with('success', 'Farm updated successfully');
    }

    /**
     * Display harvest history for a farm
     */
    public function harvests(Request $request, int $farmId): Response
    {
        $filters = $request->only(['date_from', 'date_to']);
        
        return Inertia::render('admin/farms/Harvests', [
            'farm' => $this->farmService->getFarmDetails($farmId)['farm'],
            'harvests' => $this->farmService->getHarvestHistory($farmId, $filters),
            'filters' => $filters,
        ]);
    }

    /**
     * Display productivity metrics
     */
    public function metrics(Request $request, int $farmId): Response
    {
        $period = $request->get('period', 'month');
        
        return Inertia::render('admin/farms/Metrics', [
            'farm' => $this->farmService->getFarmDetails($farmId)['farm'],
            'metrics' => $this->farmService->calculateProductivityMetrics($farmId, $period),
            'period' => $period,
        ]);
    }
}