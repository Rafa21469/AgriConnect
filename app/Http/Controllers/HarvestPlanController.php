<?php

namespace App\Http\Controllers;

use App\Models\HarvestPlan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HarvestPlanController extends Controller
{
    public function index(): View
    {
        $harvestPlans = HarvestPlan::where('user_id', auth()->id())
            ->with('gapoktan')
            ->latest('estimasi_tanggal_panen')
            ->paginate(10);

        return view('petani.harvest-plans.index', compact('harvestPlans'));
    }

    public function create(): View
    {
        return view('petani.harvest-plans.create', [
            'gapoktans' => $this->gapoktanOptions(),
        ]);
    }

    public function estimate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'komoditas' => ['required', 'string', 'max:255'],
            'luas_lahan_m2' => ['required', 'numeric', 'min:0.01'],
        ]);

        $estimasi = HarvestPlan::estimateForUser(
            auth()->id(),
            $validated['komoditas'],
            (float) $validated['luas_lahan_m2'],
        );

        return response()->json(['estimasi' => $estimasi]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateHarvestPlan($request);
        $validated['user_id'] = auth()->id();
        $validated['status'] = HarvestPlan::STATUS_RENCANA;

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('harvest-plans', 's3');
        }

        HarvestPlan::create($validated);

        return redirect()
            ->route('petani.harvest-plans.index')
            ->with('success', 'Rencana panen berhasil ditambahkan.');
    }

    public function show(HarvestPlan $harvestPlan): View
    {
        $harvestPlan = $this->ownedHarvestPlan($harvestPlan);

        $harvestPlan->load('gapoktan');

        return view('petani.harvest-plans.show', compact('harvestPlan'));
    }

    public function edit(HarvestPlan $harvestPlan): View
    {
        $harvestPlan = $this->ownedHarvestPlan($harvestPlan);

        return view('petani.harvest-plans.edit', [
            'harvestPlan' => $harvestPlan->load('gapoktan'),
            'gapoktans' => $this->gapoktanOptions(),
        ]);
    }

    public function update(Request $request, HarvestPlan $harvestPlan): RedirectResponse
    {
        $harvestPlan = $this->ownedHarvestPlan($harvestPlan);
        $validated = $this->validateHarvestPlan($request);

        if ($request->hasFile('foto')) {
            if ($harvestPlan->foto) {
                Storage::disk('s3')->delete($harvestPlan->foto);
            }

            $validated['foto'] = $request->file('foto')->store('harvest-plans', 's3');
        }

        $harvestPlan->update($validated);

        return redirect()
            ->route('petani.harvest-plans.index')
            ->with('success', 'Rencana panen berhasil diperbarui.');
    }

    public function markHarvested(Request $request, HarvestPlan $harvestPlan): RedirectResponse
    {
        $harvestPlan = $this->ownedHarvestPlan($harvestPlan);

        $validated = $request->validate([
            'volume_aktual_kg' => ['required', 'numeric', 'min:0'],
        ]);

        $harvestPlan->update([
            'volume_aktual_kg' => $validated['volume_aktual_kg'],
            'status' => HarvestPlan::STATUS_PANEN,
        ]);

        return redirect()
            ->route('petani.harvest-plans.index')
            ->with('success', 'Rencana panen ditandai sudah dipanen.');
    }

    public function destroy(HarvestPlan $harvestPlan): RedirectResponse
    {
        $harvestPlan = $this->ownedHarvestPlan($harvestPlan);

        $harvestPlan->delete();

        return redirect()
            ->route('petani.harvest-plans.index')
            ->with('success', 'Rencana panen berhasil dihapus.');
    }

    private function validateHarvestPlan(Request $request): array
    {
        return $request->validate([
            'komoditas' => ['required', 'string', 'max:255'],
            'luas_lahan_m2' => ['required', 'numeric', 'min:0'],
            'estimasi_tanggal_panen' => ['required', 'date', 'after_or_equal:today'],
            'estimasi_volume_kg' => ['required', 'numeric', 'min:0'],
            'gapoktan_id' => ['nullable', 'integer', 'exists:gapoktans,id'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
            'catatan' => ['nullable', 'string'],
        ]);
    }

    private function ownedHarvestPlan(HarvestPlan $harvestPlan): HarvestPlan
    {
        abort_unless($harvestPlan->user_id === auth()->id(), 403);

        return $harvestPlan;
    }

    private function gapoktanOptions()
    {
        $cacheKey = 'gapoktan_options_harvest_' . auth()->id();

        if (! request()->attributes->has($cacheKey)) {
            $gapoktans = auth()->user()
                ->gapoktanMemberships()
                ->with('gapoktan')
                ->get()
                ->pluck('gapoktan')
                ->filter()
                ->unique('id')
                ->values();

            request()->attributes->set($cacheKey, $gapoktans);
        }

        return request()->attributes->get($cacheKey);
    }
}
