<?php

namespace App\Http\Controllers\Admin;

use App\Domain\Processing\DTOs\DeleafingBatchData;
use App\Domain\Processing\Models\DeleafingBatch;
use App\Domain\Processing\Services\DeleafingService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DeleafingBatchController extends Controller
{
    public function __construct(
        private DeleafingService $deleafingService
    ) {}

    public function index(Request $request): Response
    {
        $deleafingBatches = DeleafingBatch::with(['user', 'driedBags', 'bales'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return Inertia::render('admin/processing/deleafing/Index', [
            'deleafingBatches' => $deleafingBatches,
            'filters' => $request->only(['search', 'stage']),
        ]);
    }

    public function create(): Response
    {
        $availableBags = $this->deleafingService->getAvailableDriedBags();

        return Inertia::render('admin/processing/deleafing/Create', [
            'availableBags' => $availableBags,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'processed_date' => ['required', 'date'],
            'dried_bag_ids' => ['required', 'array', 'min:1'],
            'dried_bag_ids.*' => ['exists:dried_bags,id'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $deleafingBatch = $this->deleafingService->createDeleafingBatch($validated);

            return redirect()
                ->route('admin.deleafing-batches.show', $deleafingBatch)
                ->with('success', 'Deleafing batch created successfully');
        } catch (\Exception $e) {
            return back()
                ->withErrors(['error' => $e->getMessage()])
                ->withInput();
        }
    }

    public function show(DeleafingBatch $deleafingBatch): Response
    {
        $deleafingBatch->load(['user', 'driedBags.dryingBatch', 'bales']);

        return Inertia::render('admin/processing/deleafing/Show', [
            'deleafingBatch' => $deleafingBatch,
            'metrics' => $this->deleafingService->getDeleafingMetrics($deleafingBatch),
        ]);
    }

    public function startPreparation(DeleafingBatch $deleafingBatch): RedirectResponse
    {
        try {
            $this->deleafingService->startPreparation($deleafingBatch);

            return back()->with('success', 'Preparation stage started');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function startFeeding(DeleafingBatch $deleafingBatch): RedirectResponse
    {
        try {
            $this->deleafingService->startFeeding($deleafingBatch);

            return back()->with('success', 'Feeding stage started');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function startDeleafing(DeleafingBatch $deleafingBatch): RedirectResponse
    {
        try {
            $this->deleafingService->startDeleafing($deleafingBatch);

            return back()->with('success', 'Deleafing process started');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function completeDeleafing(Request $request, DeleafingBatch $deleafingBatch): RedirectResponse
    {
        $validated = $request->validate([
            'leaf_weight' => ['required', 'numeric', 'min:0'],
        ]);

        try {
            $this->deleafingService->completeDeleafing($deleafingBatch, $validated);

            return back()->with('success', 'Deleafing process completed');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function createBales(Request $request, DeleafingBatch $deleafingBatch): RedirectResponse
    {
        $validated = $request->validate([
            'bales' => ['required', 'array', 'min:1'],
            'bales.*.weight' => ['required', 'numeric', 'in:100,150,200'],
            'bales.*.quality_grade' => ['nullable', 'string', 'in:premium,standard,industrial'],
            'bales.*.storage_location' => ['nullable', 'string', 'max:255'],
            'bales.*.notes' => ['nullable', 'string', 'max:500'],
        ]);

        try {
            $baleWeights = array_column($validated['bales'], 'weight');
            $this->deleafingService->validateBaleCreation($deleafingBatch, $baleWeights);
            $this->deleafingService->createBales($deleafingBatch, $validated['bales']);

            return back()->with('success', 'Bales created successfully');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function completeBaling(DeleafingBatch $deleafingBatch): RedirectResponse
    {
        try {
            $this->deleafingService->completeBaling($deleafingBatch);

            return back()->with('success', 'Baling process completed');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}