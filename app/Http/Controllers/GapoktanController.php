<?php

namespace App\Http\Controllers;

use App\Models\Gapoktan;
use App\Models\GapoktanMember;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class GapoktanController extends Controller
{
    public function index(): View
    {
        Gapoktan::ensureKetuaForAll();

        $memberships = GapoktanMember::with('gapoktan.ketua')
            ->whereHas('gapoktan')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        $availableGapoktans = Gapoktan::with('ketua')
            ->withCount('members')
            ->whereDoesntHave('members', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->latest()
            ->paginate(15);

        return view('petani.gapoktan.index', compact('memberships', 'availableGapoktans'));
    }

    public function create(): View
    {
        return view('petani.gapoktan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_gapoktan' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'provinsi' => ['required', 'string', 'max:255'],
            'kabupaten_kota' => ['required', 'string', 'max:255'],
            'kecamatan' => ['required', 'string', 'max:255'],
            'desa' => ['required', 'string', 'max:255'],
        ]);

        $gapoktan = DB::transaction(function () use ($validated) {
            $gapoktan = Gapoktan::create($validated + [
                'ketua_id' => auth()->id(),
            ]);

            $gapoktan->members()->create([
                'user_id' => auth()->id(),
                'role' => GapoktanMember::ROLE_KETUA,
            ]);

            return $gapoktan;
        });

        return redirect()
            ->route('petani.gapoktan.show', $gapoktan)
            ->with('success', 'Gapoktan berhasil dibuat. Anda menjadi ketua gapoktan.');
    }

    public function show(Gapoktan $gapoktan): View
    {
        $gapoktan->ensureKetua();
        $this->authorizeMember($gapoktan);

        $gapoktan->load(['ketua', 'members.user']);
        $currentMember = $gapoktan->members->firstWhere('user_id', auth()->id());

        return view('petani.gapoktan.show', compact('gapoktan', 'currentMember'));
    }

    public function addMember(Request $request, Gapoktan $gapoktan): RedirectResponse
    {
        $gapoktan->ensureKetua();
        $this->authorizeKetua($gapoktan);

        $validated = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ]);

        $user = User::where('email', $validated['email'])->firstOrFail();

        if (! $user->isPetani()) {
            return back()->withErrors(['email' => 'User ini bukan petani.']);
        }

        $gapoktan->members()->firstOrCreate(
            ['user_id' => $user->id],
            ['role' => GapoktanMember::ROLE_ANGGOTA]
        );

        return back()->with('success', 'Anggota gapoktan berhasil ditambahkan.');
    }

    public function join(Gapoktan $gapoktan): RedirectResponse
    {
        abort_unless(auth()->user()->isPetani(), 403);

        $gapoktan->ensureKetua();

        $gapoktan->members()->firstOrCreate(
            ['user_id' => auth()->id()],
            ['role' => GapoktanMember::ROLE_ANGGOTA]
        );

        $gapoktan->ensureKetua();

        return redirect()
            ->route('petani.gapoktan.show', $gapoktan)
            ->with('success', 'Anda berhasil bergabung sebagai anggota Gapoktan.');
    }

    public function leave(Gapoktan $gapoktan): RedirectResponse
    {
        $gapoktan->ensureKetua();
        $this->authorizeMember($gapoktan);

        $result = DB::transaction(function () use ($gapoktan) {
            $member = $gapoktan->members()
                ->where('user_id', auth()->id())
                ->lockForUpdate()
                ->firstOrFail();

            $wasKetua = $member->role === GapoktanMember::ROLE_KETUA;
            $member->delete();

            $newKetua = $gapoktan->fresh()->ensureKetua();

            return [
                'was_ketua' => $wasKetua,
                'new_ketua_name' => $newKetua?->user?->name,
            ];
        });

        $message = 'Anda berhasil keluar dari Gapoktan.';

        if ($result['was_ketua']) {
            $message = $result['new_ketua_name']
                ? "Anda berhasil keluar dari Gapoktan. {$result['new_ketua_name']} sekarang menjadi ketua."
                : 'Anda berhasil keluar dari Gapoktan. Belum ada anggota lain yang bisa menjadi ketua.';
        }

        return redirect()
            ->route('petani.gapoktan.index')
            ->with('success', $message);
    }

    private function authorizeMember(Gapoktan $gapoktan): void
    {
        abort_unless(
            $gapoktan->members()->where('user_id', auth()->id())->exists(),
            403
        );
    }

    private function authorizeKetua(Gapoktan $gapoktan): void
    {
        abort_unless(
            $gapoktan->members()
                ->where('user_id', auth()->id())
                ->where('role', GapoktanMember::ROLE_KETUA)
                ->exists(),
            403
        );
    }
}
