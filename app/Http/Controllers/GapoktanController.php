<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Gapoktan;
use App\Models\GapoktanDisbursement;
use App\Models\GapoktanMember;
use App\Models\GapoktanTransaction;
use App\Models\Product;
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

        $user = auth()->user();

        $memberships = GapoktanMember::with('gapoktan.ketua')
            ->whereHas('gapoktan')
            ->where('user_id', $user->id)
            ->where('status', GapoktanMember::STATUS_APPROVED)
            ->latest()
            ->paginate(15);

        $pendingRequests = GapoktanMember::with('gapoktan')
            ->whereHas('gapoktan')
            ->where('user_id', $user->id)
            ->where('status', GapoktanMember::STATUS_PENDING)
            ->latest()
            ->get();

        // Hanya tampilkan gapoktan yang lokasinya sesuai dengan lokasi petani
        // (provinsi, kabupaten/kota, & kecamatan yang sama). Jika profil petani
        // belum melengkapi lokasi, tidak ada gapoktan yang bisa dicari.
        $locationIncomplete = blank($user->provinsi)
            || blank($user->kabupaten_kota)
            || blank($user->kecamatan);

        $availableQuery = Gapoktan::with('ketua')
            ->withCount('members')
            ->whereDoesntHave('members', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            });

        if ($locationIncomplete) {
            $availableQuery->whereRaw('1 = 0');
        } else {
            $availableQuery
                ->where('provinsi', $user->provinsi)
                ->where('kabupaten_kota', $user->kabupaten_kota)
                ->where('kecamatan', $user->kecamatan);
        }

        $availableGapoktans = $availableQuery->latest()->paginate(15);

        return view('petani.gapoktan.index', compact('memberships', 'pendingRequests', 'availableGapoktans', 'locationIncomplete'));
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
        ]);

        $user = $request->user();

        // Lokasi gapoktan mengikuti lokasi profil ketua (pembuat) agar selalu sesuai.
        $location = [
            'provinsi' => $user->provinsi,
            'kabupaten_kota' => $user->kabupaten_kota,
            'kecamatan' => $user->kecamatan,
            'desa' => $user->desa_kelurahan,
        ];

        foreach ($location as $value) {
            if (blank($value)) {
                return back()->withInput()->withErrors([
                    'lokasi' => 'Lengkapi informasi lokasi (provinsi, kabupaten/kota, kecamatan, desa) di profil Anda terlebih dahulu sebelum membuat gapoktan.',
                ]);
            }
        }

        $gapoktan = DB::transaction(function () use ($validated, $location) {
            $gapoktan = Gapoktan::create($validated + $location + [
                'ketua_id' => auth()->id(),
            ]);

            $gapoktan->members()->create([
                'user_id' => auth()->id(),
                'role' => GapoktanMember::ROLE_KETUA,
                'status' => GapoktanMember::STATUS_APPROVED,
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

        $gapoktan->load(['ketua']);
        $gapoktan->setRelation('members', $gapoktan->members()->where('status', GapoktanMember::STATUS_APPROVED)->with('user')->get());
        $currentMember = $gapoktan->members->firstWhere('user_id', auth()->id());

        $pendingMembers = collect();

        if ($currentMember && $currentMember->role === GapoktanMember::ROLE_KETUA) {
            $pendingMembers = $gapoktan->members()
                ->where('status', GapoktanMember::STATUS_PENDING)
                ->with('user')
                ->get();
        }

        // Ringkasan untuk "beranda" gapoktan (kartu KPI di atas halaman).
        $anggotaCount = $gapoktan->members->count();

        $produkPendingCount = Product::query()
            ->where('gapoktan_id', $gapoktan->id)
            ->where('sales_channel', Product::SALES_CHANNEL_GAPOKTAN)
            ->where('status', Product::STATUS_PENDING_GAPOKTAN)
            ->count();

        $kasKomisi = (float) GapoktanTransaction::query()
            ->where('gapoktan_id', $gapoktan->id)
            ->sum('komisi_amount');

        $totalPenjualan = (float) GapoktanTransaction::query()
            ->where('gapoktan_id', $gapoktan->id)
            ->sum('gross_amount');

        // Etalase ringkas produk gapoktan yang sudah tayang di marketplace.
        $produkGapoktan = Product::query()
            ->where('gapoktan_id', $gapoktan->id)
            ->where('sales_channel', Product::SALES_CHANNEL_GAPOKTAN)
            ->where('status', Product::STATUS_PUBLISHED)
            ->with('user:id,name')
            ->latest()
            ->take(5)
            ->get();

        $produkGapoktanTotal = Product::query()
            ->where('gapoktan_id', $gapoktan->id)
            ->where('sales_channel', Product::SALES_CHANNEL_GAPOKTAN)
            ->where('status', Product::STATUS_PUBLISHED)
            ->count();

        return view('petani.gapoktan.show', compact(
            'gapoktan',
            'currentMember',
            'pendingMembers',
            'anggotaCount',
            'produkPendingCount',
            'kasKomisi',
            'totalPenjualan',
            'produkGapoktan',
            'produkGapoktanTotal',
        ));
    }

    /**
     * Dashboard keuangan gapoktan untuk ketua & bendahara: kas komisi, riwayat
     * transaksi penjualan via gapoktan, dan rekap hasil bersih per anggota.
     */
    public function finance(Gapoktan $gapoktan): View
    {
        $gapoktan->ensureKetua();
        $this->authorizeFinance($gapoktan);

        $gapoktan->load('ketua');

        $totals = GapoktanTransaction::query()
            ->where('gapoktan_id', $gapoktan->id)
            ->selectRaw('coalesce(sum(gross_amount), 0) as gross')
            ->selectRaw('coalesce(sum(komisi_amount), 0) as komisi')
            ->selectRaw('count(*) as cnt')
            ->first();

        $netDisalurkan = (float) GapoktanDisbursement::query()
            ->where('gapoktan_id', $gapoktan->id)
            ->where('status', GapoktanDisbursement::STATUS_COMPLETED)
            ->sum('amount');

        $transactions = GapoktanTransaction::query()
            ->where('gapoktan_id', $gapoktan->id)
            ->with(['customerOrder.product', 'customerOrder.seller'])
            ->latest()
            ->paginate(15);

        // Rekap hasil bersih yang diterima tiap anggota dari penjualan via gapoktan.
        $perMember = GapoktanDisbursement::query()
            ->where('gapoktan_disbursements.gapoktan_id', $gapoktan->id)
            ->where('gapoktan_disbursements.status', GapoktanDisbursement::STATUS_COMPLETED)
            ->join('users', 'gapoktan_disbursements.petani_id', '=', 'users.id')
            ->selectRaw('users.name as nama')
            ->selectRaw('coalesce(sum(gapoktan_disbursements.amount), 0) as net')
            ->selectRaw('count(*) as cnt')
            ->groupBy('gapoktan_disbursements.petani_id', 'users.name')
            ->orderByDesc('net')
            ->get();

        return view('petani.gapoktan.finance', compact('gapoktan', 'totals', 'netDisalurkan', 'transactions', 'perMember'));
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

        $member = $gapoktan->members()->firstOrCreate(
            ['user_id' => $user->id],
            ['role' => GapoktanMember::ROLE_ANGGOTA, 'status' => GapoktanMember::STATUS_APPROVED]
        );

        if ($member->wasRecentlyCreated) {
            AppNotification::record(
                $user->id,
                AppNotification::TYPE_GAPOKTAN_MEMBER_ADDED,
                'Anda ditambahkan ke Gapoktan ' . $gapoktan->nama_gapoktan,
                'Ketua Gapoktan ' . $gapoktan->nama_gapoktan . ' menambahkan Anda sebagai anggota.',
                route('petani.gapoktan.show', $gapoktan),
            );
        }

        $gapoktan->ensureGroupConversation();

        if ($member->wasRecentlyCreated) {
            $gapoktan->postSystemMessage('🌱 ' . $user->name . ' ditambahkan sebagai anggota gapoktan.');
        }

        return back()->with('success', 'Anggota gapoktan berhasil ditambahkan.');
    }

    public function join(Gapoktan $gapoktan): RedirectResponse
    {
        $user = auth()->user();

        abort_unless($user->isPetani(), 403);

        // Hanya boleh bergabung dengan gapoktan yang lokasinya sesuai (provinsi, kabupaten/kota, & kecamatan).
        abort_if(
            blank($user->provinsi) || blank($user->kabupaten_kota) || blank($user->kecamatan)
                || $gapoktan->provinsi !== $user->provinsi
                || $gapoktan->kabupaten_kota !== $user->kabupaten_kota
                || $gapoktan->kecamatan !== $user->kecamatan,
            403,
            'Anda hanya dapat bergabung dengan gapoktan di wilayah Anda.'
        );

        $gapoktan->ensureKetua();

        $member = $gapoktan->members()->firstOrCreate(
            ['user_id' => $user->id],
            ['role' => GapoktanMember::ROLE_ANGGOTA, 'status' => GapoktanMember::STATUS_PENDING]
        );

        $gapoktan->ensureKetua();

        if (! $member->wasRecentlyCreated) {
            $message = $member->status === GapoktanMember::STATUS_PENDING
                ? 'Permintaan Anda masih menunggu persetujuan ketua.'
                : 'Anda sudah menjadi anggota Gapoktan ini.';

            return redirect()
                ->route('petani.gapoktan.index')
                ->with('success', $message);
        }

        if ($gapoktan->ketua_id) {
            AppNotification::record(
                $gapoktan->ketua_id,
                AppNotification::TYPE_GAPOKTAN_JOIN_REQUEST,
                'Permintaan bergabung Gapoktan ' . $gapoktan->nama_gapoktan,
                $user->name . ' ingin bergabung sebagai anggota.',
                route('petani.gapoktan.show', $gapoktan),
            );
        }

        return redirect()
            ->route('petani.gapoktan.index')
            ->with('success', 'Permintaan bergabung terkirim, menunggu persetujuan ketua.');
    }

    public function approveMember(Gapoktan $gapoktan, GapoktanMember $member): RedirectResponse
    {
        $gapoktan->ensureKetua();
        $this->authorizeKetua($gapoktan);
        abort_unless($member->gapoktan_id === $gapoktan->id, 404);

        $member->update(['status' => GapoktanMember::STATUS_APPROVED]);

        AppNotification::record(
            $member->user_id,
            AppNotification::TYPE_GAPOKTAN_JOIN_APPROVED,
            'Permintaan bergabung disetujui',
            'Anda resmi menjadi anggota Gapoktan ' . $gapoktan->nama_gapoktan . '.',
            route('petani.gapoktan.show', $gapoktan),
        );

        $gapoktan->ensureGroupConversation();
        $gapoktan->postSystemMessage('🌱 ' . ($member->user?->name ?? 'Anggota baru') . ' bergabung sebagai anggota gapoktan.');

        return back()->with('success', 'Permintaan bergabung disetujui.');
    }

    public function rejectMember(Gapoktan $gapoktan, GapoktanMember $member): RedirectResponse
    {
        $gapoktan->ensureKetua();
        $this->authorizeKetua($gapoktan);
        abort_unless($member->gapoktan_id === $gapoktan->id, 404);

        $userId = $member->user_id;
        $member->delete();

        AppNotification::record(
            $userId,
            AppNotification::TYPE_GAPOKTAN_JOIN_REJECTED,
            'Permintaan bergabung ditolak',
            'Permintaan Anda untuk bergabung dengan Gapoktan ' . $gapoktan->nama_gapoktan . ' ditolak ketua.',
            route('petani.gapoktan.index'),
        );

        $gapoktan->ensureGroupConversation();

        return back()->with('success', 'Permintaan bergabung ditolak.');
    }

    public function leave(Gapoktan $gapoktan): RedirectResponse
    {
        $gapoktan->ensureKetua();
        $this->authorizeMember($gapoktan);

        $leaverName = auth()->user()->name;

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

        $gapoktan->ensureGroupConversation();
        $gapoktan->postSystemMessage('👋 ' . $leaverName . ' keluar dari gapoktan.');

        if ($result['was_ketua'] && $result['new_ketua_name']) {
            $gapoktan->postSystemMessage('👑 ' . $result['new_ketua_name'] . ' kini menjadi ketua gapoktan.');
        }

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

    /**
     * Ketua menetapkan jabatan anggota: sekretaris, bendahara, atau kembali
     * jadi anggota biasa. Maksimal 1 sekretaris & 1 bendahara per gapoktan —
     * mengangkat yang baru otomatis menurunkan pemegang lama jadi anggota.
     */
    public function assignRole(Request $request, Gapoktan $gapoktan, GapoktanMember $member): RedirectResponse
    {
        $gapoktan->ensureKetua();
        $this->authorizeKetua($gapoktan);

        abort_unless($member->gapoktan_id === $gapoktan->id, 404);
        abort_if($member->role === GapoktanMember::ROLE_KETUA, 422, 'Jabatan ketua diganti lewat serah-terima, bukan dari sini.');
        abort_unless($member->status === GapoktanMember::STATUS_APPROVED, 422, 'Hanya anggota aktif yang bisa diberi jabatan.');

        $validated = $request->validate([
            'role' => ['required', 'in:' . implode(',', [
                GapoktanMember::ROLE_ANGGOTA,
                GapoktanMember::ROLE_SEKRETARIS,
                GapoktanMember::ROLE_BENDAHARA,
            ])],
        ]);

        $role = $validated['role'];

        DB::transaction(function () use ($gapoktan, $member, $role) {
            // Jabatan sekretaris/bendahara tunggal: turunkan pemegang lama dulu.
            if (in_array($role, [GapoktanMember::ROLE_SEKRETARIS, GapoktanMember::ROLE_BENDAHARA], true)) {
                $gapoktan->members()
                    ->where('role', $role)
                    ->whereKeyNot($member->getKey())
                    ->update(['role' => GapoktanMember::ROLE_ANGGOTA]);
            }

            $member->update(['role' => $role]);
        });

        if ($member->user_id) {
            AppNotification::record(
                $member->user_id,
                AppNotification::TYPE_GAPOKTAN_ROLE_CHANGED,
                'Jabatan Anda diperbarui',
                'Ketua menetapkan Anda sebagai ' . ucfirst($role) . ' di Gapoktan ' . $gapoktan->nama_gapoktan . '.',
                route('petani.gapoktan.show', $gapoktan),
            );
        }

        $gapoktan->postSystemMessage('📋 ' . ($member->user?->name ?? 'Anggota') . ' ditetapkan sebagai ' . ucfirst($role) . ' gapoktan.');

        return back()->with('success', 'Jabatan ' . ($member->user?->name ?? 'anggota') . ' diperbarui menjadi ' . ucfirst($role) . '.');
    }

    /**
     * Ketua menyerahkan kepemimpinan ke anggota lain. Ketua lama turun menjadi
     * anggota dan tetap berada di gapoktan (berbeda dengan keluar total).
     */
    public function transferLeadership(Request $request, Gapoktan $gapoktan): RedirectResponse
    {
        $gapoktan->ensureKetua();
        $this->authorizeKetua($gapoktan);

        $validated = $request->validate([
            'member_id' => ['required', 'integer'],
        ]);

        $newKetua = DB::transaction(function () use ($gapoktan, $validated) {
            $newKetua = $gapoktan->members()
                ->whereKey($validated['member_id'])
                ->where('status', GapoktanMember::STATUS_APPROVED)
                ->whereHas('user')
                ->lockForUpdate()
                ->firstOrFail();

            abort_if($newKetua->user_id === auth()->id(), 422, 'Anda sudah menjadi ketua.');

            // Ketua lama turun jadi anggota, penerus naik jadi ketua.
            $gapoktan->members()
                ->where('role', GapoktanMember::ROLE_KETUA)
                ->update(['role' => GapoktanMember::ROLE_ANGGOTA]);

            $newKetua->update(['role' => GapoktanMember::ROLE_KETUA]);
            $gapoktan->forceFill(['ketua_id' => $newKetua->user_id])->save();

            return $newKetua->fresh('user');
        });

        AppNotification::record(
            $newKetua->user_id,
            AppNotification::TYPE_GAPOKTAN_ROLE_CHANGED,
            'Anda menjadi ketua Gapoktan ' . $gapoktan->nama_gapoktan,
            'Kepemimpinan gapoktan dialihkan kepada Anda oleh ketua sebelumnya.',
            route('petani.gapoktan.show', $gapoktan),
        );

        $gapoktan->postSystemMessage('👑 ' . ($newKetua->user?->name ?? 'Anggota') . ' kini menjadi ketua gapoktan.');

        return back()->with('success', 'Kepemimpinan dialihkan kepada ' . ($newKetua->user?->name ?? 'anggota terpilih') . '.');
    }

    private function authorizeMember(Gapoktan $gapoktan): void
    {
        abort_unless(
            $gapoktan->members()
                ->where('user_id', auth()->id())
                ->where('status', GapoktanMember::STATUS_APPROVED)
                ->exists(),
            403
        );
    }

    private function authorizeKetua(Gapoktan $gapoktan): void
    {
        abort_unless(
            $gapoktan->members()
                ->where('user_id', auth()->id())
                ->where('role', GapoktanMember::ROLE_KETUA)
                ->where('status', GapoktanMember::STATUS_APPROVED)
                ->exists(),
            403
        );
    }

    /**
     * Keuangan gapoktan hanya boleh diakses oleh ketua dan bendahara gapoktan.
     */
    private function authorizeFinance(Gapoktan $gapoktan): void
    {
        abort_unless(
            $gapoktan->members()
                ->where('user_id', auth()->id())
                ->where('status', GapoktanMember::STATUS_APPROVED)
                ->whereIn('role', [GapoktanMember::ROLE_KETUA, GapoktanMember::ROLE_BENDAHARA])
                ->exists(),
            403
        );
    }
}
