<?php

namespace App\Http\Controllers;

use App\Models\HarvestPlan;
use App\Services\OpenRouterService;
use App\Services\PricePredictionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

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

    /**
     * Estimasi pendapatan panen (hybrid): rentang harga/kg dari data riil
     * (PricePredictionService) dikalikan estimasi volume, lalu narasi LLM.
     */
    public function estimateIncome(
        Request $request,
        PricePredictionService $predictor,
        OpenRouterService $openRouter
    ): JsonResponse {
        $validated = $request->validate([
            'komoditas' => ['required', 'string', 'max:255'],
            'estimasi_volume_kg' => ['required', 'numeric', 'min:0.01'],
        ]);

        $prediction = $predictor->predictByCommodity($validated['komoditas']);

        if (! $prediction['available']) {
            return response()->json([
                'available' => false,
                'message' => "Belum ada data harga pasar untuk \"{$validated['komoditas']}\" di platform, jadi pendapatan belum bisa diperkirakan.",
            ]);
        }

        $volume = (float) $validated['estimasi_volume_kg'];
        $perKg = $prediction['per_kg'];

        $income = [
            'min' => round($perKg['min'] * $volume),
            'median' => round($perKg['median'] * $volume),
            'max' => round($perKg['max'] * $volume),
        ];

        $narrative = $this->buildIncomeNarrative(
            $openRouter,
            $validated['komoditas'],
            $volume,
            $perKg,
            $income,
            $prediction
        );

        return response()->json([
            'available' => true,
            'confidence' => $prediction['confidence'],
            'basis' => $prediction['basis'],
            'sample_size' => $prediction['sample_size'],
            'per_kg' => $perKg,
            'volume_kg' => $volume,
            'income' => $income,
            'narrative' => $narrative,
        ]);
    }

    private function buildIncomeNarrative(
        OpenRouterService $openRouter,
        string $komoditas,
        float $volume,
        array $perKg,
        array $income,
        array $prediction
    ): ?string {
        $basis = $prediction['basis'] === 'transaksi'
            ? "{$prediction['sample_size']} transaksi terbayar"
            : "{$prediction['sample_size']} produk listing aktif";

        $facts = [
            "Komoditas: {$komoditas}",
            'Estimasi volume panen: ' . number_format($volume, 0, ',', '.') . ' kg',
            'Harga pasar per kg: Rp' . number_format($perKg['min'], 0, ',', '.')
                . ' sampai Rp' . number_format($perKg['max'], 0, ',', '.'),
            'Estimasi pendapatan: Rp' . number_format($income['min'], 0, ',', '.')
                . ' sampai Rp' . number_format($income['max'], 0, ',', '.'),
            'Estimasi pendapatan tengah: Rp' . number_format($income['median'], 0, ',', '.'),
            "Dasar data: {$basis}",
            "Tingkat keyakinan: {$prediction['confidence']}",
        ];

        $system = <<<'PROMPT'
        Anda penasihat agribisnis untuk petani Indonesia.
        Tugas: beri ringkasan singkat soal potensi pendapatan panen.

        Aturan ketat:
        - Maksimal 2 kalimat, Bahasa Indonesia, ramah dan membumi.
        - DILARANG menyebut angka rupiah lain selain yang diberikan pada data.
        - Jika keyakinan "sedang", ingatkan singkat bahwa data pasar masih terbatas sehingga angka bersifat perkiraan.
        - Keluarkan hanya teks ringkasannya, tanpa pembuka/penutup.
        PROMPT;

        $prompt = "Data estimasi pendapatan panen:\n- " . implode("\n- ", $facts);

        try {
            $narrative = trim($openRouter->ask($prompt, maxTokens: 170, systemContext: $system));

            return $narrative !== '' ? $narrative : null;
        } catch (Throwable $exception) {
            report($exception);

            return null;
        }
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

    public function show(HarvestPlan $harvestPlan, PricePredictionService $predictor): View
    {
        $harvestPlan = $this->ownedHarvestPlan($harvestPlan);

        $harvestPlan->load('gapoktan');

        // Proyeksi pendapatan: harga pasar/kg x estimasi volume. Tanpa LLM di sini
        // agar halaman detail tetap ringan; null bila data pasar belum cukup.
        $incomeProjection = null;
        $prediction = $predictor->predictByCommodity($harvestPlan->komoditas);

        if ($prediction['available']) {
            $volume = (float) $harvestPlan->estimasi_volume_kg;
            $incomeProjection = [
                'confidence' => $prediction['confidence'],
                'basis' => $prediction['basis'],
                'sample_size' => $prediction['sample_size'],
                'per_kg' => $prediction['per_kg'],
                'income' => [
                    'min' => round($prediction['per_kg']['min'] * $volume),
                    'median' => round($prediction['per_kg']['median'] * $volume),
                    'max' => round($prediction['per_kg']['max'] * $volume),
                ],
            ];
        }

        return view('petani.harvest-plans.show', compact('harvestPlan', 'incomeProjection'));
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
