<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Farming\Models\HarvestBatch;
use App\Domain\Processing\DTOs\DryingBatchData;
use App\Domain\Processing\Models\Dryer;
use App\Domain\Processing\Models\DryingBatch;
use App\Domain\Processing\Services\DryingService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DryingBatchController extends Controller
{
    public function __construct(
        private DryingService $dryingService
    ) {}

    public function index(Request $request): Response
    {
        $dryingBatches = DryingBatch::with(['dryer', 'user', 'harvestBatches', 'driedBags'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return Inertia::render('admin/processing/drying/Index', [
            'dryingBatches' => $dryingBatches,
            'filters' => $request->only(['search', 'stage', 'dryer_id']),
        ]);
    }

    public function create(): Response
    {
        $dryers = $this->dryingService->getAvailableDryers();
        $harvestBatches = HarvestBatch::where('status', 'delivered')
            ->with('field.farm')
            ->get()
            ->map(function ($batch) {
                return [
                    'id' => $batch->id,
                    'batch_code' => $batch->batch_code,
                    'wet_weight' => $batch->wet_weight,
                    'harvest_date' => $batch->harvest_date,
                    'field' => [
                        'name' => $batch->field->name ?? 'Unknown',
                        'farm' => $batch->field->farm->name ?? 'Unknown',
                    ],
                ];
            });

        return Inertia::render('admin/processing/drying/Create', [
            'dryers' => $dryers,
            'harvestBatches' => $harvestBatches,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'process_date' => ['required', 'date'],
            'dryer_id' => ['required', 'exists:dryers,id'],
            'harvest_batch_ids' => ['required', 'array', 'min:1'],
            'harvest_batch_ids.*' => ['exists:harvest_batches,id'],
            'target_temperature' => ['nullable', 'numeric', 'min:35', 'max:45'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $dryingBatch = $this->dryingService->createDryingBatch($validated);

            return redirect()
                ->route('admin.drying-batches.show', $dryingBatch)
                ->with('success', 'Drying batch created successfully');
        } catch (\Exception $e) {
            return back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }

    public function show(DryingBatch $dryingBatch): Response
    {
        $dryingBatch->load(['dryer', 'user', 'harvestBatches.field.farm', 'driedBags']);

        return Inertia::render('admin/processing/drying/Show', [
            'dryingBatch' => $dryingBatch,
            'metrics' => $this->dryingService->getDryingMetrics($dryingBatch),
        ]);
    }

    public function startDrying(DryingBatch $dryingBatch): RedirectResponse
    {
        try {
            $this->dryingService->startDrying($dryingBatch);

            return back()->with('success', 'Drying process started');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function completeDrying(Request $request, DryingBatch $dryingBatch): RedirectResponse
    {
        $validated = $request->validate([
            'actual_temperature' => ['nullable', 'numeric', 'min:35', 'max:45'],
            'moisture_content' => ['nullable', 'numeric', 'min:0', 'max:100'],
        ]);

        try {
            $this->dryingService->completeDrying($dryingBatch, $validated);

            return back()->with('success', 'Drying process completed');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function addBags(Request $request, DryingBatch $dryingBatch): RedirectResponse
    {
        $validated = $request->validate([
            'bags' => ['required', 'array', 'min:1'],
            'bags.*.weight' => ['required', 'numeric', 'min:1', 'max:100'],
            'bags.*.moisture_content' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'bags.*.storage_location' => ['nullable', 'string', 'max:255'],
            'bags.*.notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $this->dryingService->createDriedBags($dryingBatch, $validated['bags']);

            return back()->with('success', 'Dried bags added successfully');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function completeBagging(DryingBatch $dryingBatch): RedirectResponse
    {
        try {
            $this->dryingService->completeBagging($dryingBatch);

            return back()->with('success', 'Bagging process completed');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}