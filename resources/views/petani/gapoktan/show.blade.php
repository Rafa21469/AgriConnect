<x-app-layout>
    <div class="min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-zinc-950 dark:text-zinc-100">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include('petani.gapoktan._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5">
                <section class="border-b border-slate-100 pb-5 dark:border-zinc-800">
                    <a href="{{ route('petani.gapoktan.index') }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600 dark:text-zinc-400">← Kembali ke Gapoktan</a>
                    <h1 class="mt-3 text-2xl font-bold text-slate-900 dark:text-zinc-100">{{ $gapoktan->nama_gapoktan }}</h1>
                    <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">{{ $gapoktan->desa }}, {{ $gapoktan->kecamatan }}, {{ $gapoktan->kabupaten_kota }}</p>
                </section>

                {{-- Beranda gapoktan: ringkasan KPI + aksi cepat --}}
                @php $isKetua = $currentMember->role === \App\Models\GapoktanMember::ROLE_KETUA; @endphp
                @php $isPengurus = in_array($currentMember->role, [\App\Models\GapoktanMember::ROLE_KETUA, \App\Models\GapoktanMember::ROLE_BENDAHARA], true); @endphp

                <section class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-md shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                        <p class="text-xs font-bold uppercase text-emerald-700 dark:text-emerald-400">Anggota</p>
                        <p class="mt-2 text-2xl font-bold text-slate-950 dark:text-zinc-50">{{ number_format($anggotaCount ?? 0, 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Anggota aktif</p>
                    </div>
                    <div class="rounded-2xl border border-amber-100 bg-white p-5 shadow-md shadow-amber-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                        <p class="text-xs font-bold uppercase text-amber-700 dark:text-amber-400">Produk Menunggu</p>
                        <p class="mt-2 text-2xl font-bold text-slate-950 dark:text-zinc-50">{{ number_format($produkPendingCount ?? 0, 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Perlu persetujuan ketua</p>
                    </div>
                    <div class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-md shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                        <p class="text-xs font-bold uppercase text-emerald-700 dark:text-emerald-400">Kas Komisi</p>
                        <p class="mt-2 text-2xl font-bold text-slate-950 dark:text-zinc-50">Rp {{ number_format($kasKomisi ?? 0, 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Terkumpul di kas</p>
                    </div>
                    <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-md shadow-slate-900/5 dark:border-zinc-800 dark:bg-zinc-900">
                        <p class="text-xs font-bold uppercase text-slate-500 dark:text-zinc-400">Total Penjualan</p>
                        <p class="mt-2 text-2xl font-bold text-slate-950 dark:text-zinc-50">Rp {{ number_format($totalPenjualan ?? 0, 0, ',', '.') }}</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Via gapoktan (kotor)</p>
                    </div>
                </section>

                <section class="mt-4 flex flex-wrap gap-2">
                    <a href="{{ route('petani.gapoktan.chat', $gapoktan) }}" class="inline-flex items-center gap-2 rounded-xl border border-emerald-200 bg-white px-4 py-2 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50 dark:border-zinc-700 dark:bg-zinc-900 dark:text-emerald-400 dark:hover:bg-zinc-800"><x-app-icon name="message-circle-more.svg" class="[&>svg]:h-4 [&>svg]:w-4" /> Grup Chat</a>
                    @if ($isPengurus)
                        <a href="{{ route('petani.gapoktan.finance', $gapoktan) }}" class="inline-flex items-center gap-2 rounded-xl border border-amber-200 bg-white px-4 py-2 text-sm font-bold text-amber-700 transition hover:bg-amber-50 dark:border-zinc-700 dark:bg-zinc-900 dark:text-amber-400 dark:hover:bg-zinc-800"><x-app-icon name="chart-column-big.svg" class="[&>svg]:h-4 [&>svg]:w-4" /> Keuangan</a>
                    @endif
                    @if ($isKetua)
                        <a href="{{ route('petani.gapoktan-products.index') }}" class="inline-flex items-center gap-2 rounded-xl border border-emerald-200 bg-white px-4 py-2 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50 dark:border-zinc-700 dark:bg-zinc-900 dark:text-emerald-400 dark:hover:bg-zinc-800">
                            <x-app-icon name="package-check.svg" class="[&>svg]:h-4 [&>svg]:w-4" /> Approve Produk
                            @if (($produkPendingCount ?? 0) > 0)
                                <span class="rounded-full bg-amber-500 px-2 py-0.5 text-xs font-bold text-white">{{ $produkPendingCount }}</span>
                            @endif
                        </a>
                    @endif
                </section>

                @if (session('success'))
                    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" x-transition.opacity.duration.300ms class="mt-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-bold text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                <section class="mt-6 grid gap-5 xl:grid-cols-[1fr_360px]">
                    <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-xl shadow-emerald-900/10 dark:border-zinc-800 dark:bg-zinc-900">
                        <h2 class="text-xl font-bold text-slate-950">Detail Gapoktan</h2>
                        <p class="mt-3 text-sm leading-6 text-slate-500">{{ $gapoktan->deskripsi ?: 'Belum ada deskripsi.' }}</p>

                        <div class="mt-6 grid gap-3 sm:grid-cols-2">
                            <div class="rounded-2xl bg-emerald-50 p-4">
                                <p class="text-sm text-slate-500">Ketua</p>
                                <p class="mt-1 font-bold text-slate-950">{{ $gapoktan->ketua?->name ?? 'Belum ada ketua' }}</p>
                            </div>
                            <div class="rounded-2xl bg-emerald-50 p-4">
                                <p class="text-sm text-slate-500">Jumlah Anggota</p>
                                <p class="mt-1 font-bold text-slate-950">{{ $gapoktan->members->count() }}</p>
                            </div>
                            <div class="rounded-2xl bg-emerald-50 p-4">
                                <p class="text-sm text-slate-500">Provinsi</p>
                                <p class="mt-1 font-bold text-slate-950">{{ $gapoktan->provinsi }}</p>
                            </div>
                            <div class="rounded-2xl bg-emerald-50 p-4">
                                <p class="text-sm text-slate-500">Kabupaten/Kota</p>
                                <p class="mt-1 font-bold text-slate-950">{{ $gapoktan->kabupaten_kota }}</p>
                            </div>
                        </div>

                        <div class="mt-6 border-t border-slate-100 pt-6 dark:border-zinc-800">
                            <div class="flex items-center justify-between gap-3">
                                <h3 class="text-lg font-bold text-slate-950 dark:text-zinc-100">Produk Gapoktan</h3>
                                @if ($produkGapoktanTotal > 5)
                                    <a href="{{ route('petani.gapoktan-products.index') }}" class="text-sm font-bold text-emerald-700 transition hover:text-emerald-600 dark:text-emerald-400">Lihat semua ({{ $produkGapoktanTotal }})</a>
                                @endif
                            </div>
                            <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Produk anggota yang tayang di marketplace melalui gapoktan.</p>

                            @if ($produkGapoktan->isEmpty())
                                <div class="mt-4 rounded-2xl border border-dashed border-emerald-200 bg-emerald-50/40 px-4 py-8 text-center dark:border-zinc-700 dark:bg-zinc-800/40">
                                    <p class="text-sm font-semibold text-slate-500 dark:text-zinc-400">Belum ada produk gapoktan yang tayang.</p>
                                </div>
                            @else
                                <ul class="mt-4 space-y-3">
                                    @foreach ($produkGapoktan as $produk)
                                        <li class="flex items-center gap-4 rounded-2xl border border-emerald-100 p-3 transition hover:border-emerald-200 hover:bg-emerald-50/50 dark:border-zinc-800 dark:hover:bg-zinc-800/50">
                                            <div class="h-14 w-14 shrink-0 overflow-hidden rounded-xl bg-emerald-50 dark:bg-zinc-800">
                                                @if ($produk->gambar_url)
                                                    <img src="{{ $produk->gambar_url }}" alt="{{ $produk->nama_produk }}" class="h-full w-full object-cover">
                                                @else
                                                    <div class="grid h-full w-full place-items-center text-emerald-600 [&>svg]:h-6 [&>svg]:w-6"><x-app-icon name="wheat.svg" /></div>
                                                @endif
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <p class="truncate font-bold text-slate-950 dark:text-zinc-100">{{ $produk->nama_produk }}</p>
                                                <p class="truncate text-xs text-slate-500 dark:text-zinc-400">{{ $produk->kategoriLabel() }} · oleh {{ $produk->user?->name ?? 'Anggota' }}</p>
                                            </div>
                                            <div class="shrink-0 text-right">
                                                <p class="font-bold text-emerald-700 dark:text-emerald-400">Rp {{ number_format((float) $produk->harga, 0, ',', '.') }}</p>
                                                <p class="text-xs text-slate-500 dark:text-zinc-400">Stok {{ number_format($produk->stok, 0, ',', '.') }}</p>
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif
                        </div>
                    </div>

                    <div class="space-y-5">
                        <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-xl shadow-emerald-900/10 dark:border-zinc-800 dark:bg-zinc-900">
                            <h2 class="text-lg font-bold text-slate-950">Grup Chat Gapoktan</h2>
                            <p class="mt-1 text-sm text-slate-500">Diskusi bersama seluruh anggota gapoktan.</p>
                            <a href="{{ route('petani.gapoktan.chat', $gapoktan) }}" class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                                <x-app-icon name="message-circle-more.svg" class="[&>svg]:h-[18px] [&>svg]:w-[18px]" /> Buka Grup Chat
                            </a>
                        </div>

                        @if (in_array($currentMember->role, [\App\Models\GapoktanMember::ROLE_KETUA, \App\Models\GapoktanMember::ROLE_BENDAHARA], true))
                            <div class="rounded-2xl border border-amber-100 bg-white p-6 shadow-xl shadow-amber-900/10 dark:border-zinc-800 dark:bg-zinc-900">
                                <h2 class="text-lg font-bold text-slate-950 dark:text-zinc-100">Keuangan Gapoktan</h2>
                                <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Kas komisi, riwayat transaksi, dan rekap pendapatan anggota.</p>
                                <a href="{{ route('petani.gapoktan.finance', $gapoktan) }}" class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-amber-500 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-amber-500/20 transition hover:bg-amber-400">
                                    <x-app-icon name="chart-column-big.svg" class="[&>svg]:h-[18px] [&>svg]:w-[18px]" /> Buka Keuangan
                                </a>
                            </div>
                        @endif

                        @if ($currentMember->role === \App\Models\GapoktanMember::ROLE_KETUA)
                            <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-xl shadow-emerald-900/10 dark:border-zinc-800 dark:bg-zinc-900">
                                <h2 class="text-lg font-bold text-slate-950">Tambah Anggota</h2>
                                <p class="mt-1 text-sm text-slate-500">Masukkan email user dengan role petani.</p>
                                <form method="POST" action="{{ route('petani.gapoktan.members.store', $gapoktan) }}" class="mt-4 space-y-4">
                                    @csrf
                                    <div>
                                        <label for="email" class="text-sm font-bold text-slate-700">Email Petani</label>
                                        <input id="email" name="email" type="email" value="{{ old('email') }}" class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
                                        @error('email')<p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>@enderror
                                    </div>
                                    <button type="submit" class="w-full rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">Tambah Anggota</button>
                                </form>
                            </div>
                        @endif

                        <div class="rounded-2xl border border-red-100 bg-white p-6 shadow-xl shadow-red-900/10 dark:border-red-900/40 dark:bg-zinc-900">
                            <h2 class="text-lg font-bold text-slate-950">Keluar dari Gapoktan</h2>
                            <p class="mt-2 text-sm leading-6 text-slate-500">
                                @if ($currentMember->role === \App\Models\GapoktanMember::ROLE_KETUA)
                                    Jika Anda keluar sebagai ketua, anggota berikutnya akan otomatis menjadi ketua Gapoktan.
                                @else
                                    Jika Anda keluar sebagai anggota, ketua Gapoktan tetap tidak berubah.
                                @endif
                            </p>
                            <form method="POST" action="{{ route('petani.gapoktan.leave', $gapoktan) }}" class="mt-4" data-confirm="Anda akan keluar dari Gapoktan ini dan kehilangan akses keanggotaannya." data-confirm-title="Keluar dari Gapoktan?" data-confirm-ok="Ya, keluar">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="w-full rounded-xl bg-red-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-red-600/20 transition hover:bg-red-500">
                                    Keluar dari Gapoktan
                                </button>
                            </form>
                        </div>
                    </div>
                </section>

                @if ($currentMember->role === \App\Models\GapoktanMember::ROLE_KETUA && $pendingMembers->isNotEmpty())
                    <section class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-6 shadow-xl shadow-amber-900/10">
                        <h2 class="text-xl font-bold text-slate-950">Permintaan Bergabung</h2>
                        <div class="mt-5 overflow-x-auto">
                            <table class="min-w-full divide-y divide-amber-200">
                                <thead>
                                    <tr>
                                        <th class="px-5 py-3 text-left text-xs font-bold uppercase text-amber-800">Nama</th>
                                        <th class="px-5 py-3 text-left text-xs font-bold uppercase text-amber-800">Email</th>
                                        <th class="px-5 py-3 text-left text-xs font-bold uppercase text-amber-800">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-amber-200">
                                    @foreach ($pendingMembers as $pending)
                                        <tr>
                                            <td class="px-5 py-4 font-bold text-slate-950">{{ $pending->user?->name ?? 'User tidak ditemukan' }}</td>
                                            <td class="px-5 py-4 text-sm text-slate-500">{{ $pending->user?->email ?? '-' }}</td>
                                            <td class="px-5 py-4">
                                                <div class="flex gap-2">
                                                    <form method="POST" action="{{ route('petani.gapoktan.members.approve', [$gapoktan, $pending]) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-emerald-500">Setujui</button>
                                                    </form>
                                                    <form method="POST" action="{{ route('petani.gapoktan.members.reject', [$gapoktan, $pending]) }}" data-confirm="Permintaan bergabung ini akan ditolak." data-confirm-title="Tolak permintaan?" data-confirm-ok="Ya, tolak">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="rounded-xl bg-red-600 px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-red-500">Tolak</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </section>
                @endif

                <section class="mt-6 rounded-2xl border border-emerald-100 bg-white p-6 shadow-xl shadow-emerald-900/10 dark:border-zinc-800 dark:bg-zinc-900">
                    <h2 class="text-xl font-bold text-slate-950">Anggota Gapoktan</h2>
                    <div class="mt-5 overflow-x-auto">
                        <table class="min-w-full divide-y divide-emerald-100">
                            <thead class="bg-emerald-50">
                                <tr>
                                    <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800">Nama</th>
                                    <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800">Email</th>
                                    <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800">Role</th>
                                    <th class="px-5 py-4 text-left text-xs font-bold uppercase text-emerald-800">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-emerald-100">
                                @foreach ($gapoktan->members as $member)
                                    <tr class="hover:bg-emerald-50/60">
                                        <td class="px-5 py-4 font-bold text-slate-950">{{ $member->user?->name ?? 'User tidak ditemukan' }}</td>
                                        <td class="px-5 py-4 text-sm text-slate-500">{{ $member->user?->email ?? '-' }}</td>
                                        <td class="px-5 py-4">
                                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-sm font-bold text-emerald-700">{{ ucfirst($member->role) }}</span>
                                        </td>
                                        <td class="px-5 py-4">
                                            <div class="flex flex-wrap items-center gap-2">
                                                @if ($member->user && $member->user->isNot(auth()->user()))
                                                    <form method="POST" action="{{ route('chat.start') }}">
                                                        @csrf
                                                        <input type="hidden" name="user_id" value="{{ $member->user->id }}">
                                                        <button type="submit" class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-emerald-500">
                                                            Chat
                                                        </button>
                                                    </form>
                                                @endif

                                                @if ($currentMember->role === \App\Models\GapoktanMember::ROLE_KETUA && $member->role !== \App\Models\GapoktanMember::ROLE_KETUA && $member->user)
                                                    <form method="POST" action="{{ route('petani.gapoktan.members.role', [$gapoktan, $member]) }}" class="flex items-center gap-2">
                                                        @csrf
                                                        @method('PATCH')
                                                        <select name="role" class="rounded-xl border border-emerald-200 px-2 py-1.5 text-xs font-semibold text-slate-700 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-200">
                                                            <option value="anggota" @selected($member->role === \App\Models\GapoktanMember::ROLE_ANGGOTA)>Anggota</option>
                                                            <option value="sekretaris" @selected($member->role === \App\Models\GapoktanMember::ROLE_SEKRETARIS)>Sekretaris</option>
                                                            <option value="bendahara" @selected($member->role === \App\Models\GapoktanMember::ROLE_BENDAHARA)>Bendahara</option>
                                                        </select>
                                                        <button type="submit" class="rounded-xl bg-amber-500 px-3 py-1.5 text-xs font-bold text-white transition hover:bg-amber-400">Simpan</button>
                                                    </form>
                                                    <form method="POST" action="{{ route('petani.gapoktan.transfer', $gapoktan) }}" data-confirm="{{ $member->user->name }} akan menjadi ketua dan Anda turun menjadi anggota biasa." data-confirm-title="Alihkan kepemimpinan?" data-confirm-ok="Ya, jadikan ketua" data-confirm-variant="primary">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="member_id" value="{{ $member->id }}">
                                                        <button type="submit" class="rounded-xl border border-emerald-300 px-3 py-1.5 text-xs font-bold text-emerald-700 transition hover:bg-emerald-50 dark:border-zinc-700 dark:text-emerald-400 dark:hover:bg-zinc-800">Jadikan Ketua</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            </main>
        </div>
    </div>
</x-app-layout>
