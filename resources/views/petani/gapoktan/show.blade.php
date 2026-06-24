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
                    </div>

                    <div class="space-y-5">
                        <div class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-xl shadow-emerald-900/10 dark:border-zinc-800 dark:bg-zinc-900">
                            <h2 class="text-lg font-bold text-slate-950">Grup Chat Gapoktan</h2>
                            <p class="mt-1 text-sm text-slate-500">Diskusi bersama seluruh anggota gapoktan.</p>
                            <a href="{{ route('petani.gapoktan.chat', $gapoktan) }}" class="mt-4 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                                💬 Buka Grup Chat
                            </a>
                        </div>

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
                            <form method="POST" action="{{ route('petani.gapoktan.leave', $gapoktan) }}" class="mt-4" onsubmit="return confirm('Yakin ingin keluar dari Gapoktan ini?')">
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
                                                    <form method="POST" action="{{ route('petani.gapoktan.members.reject', [$gapoktan, $pending]) }}" onsubmit="return confirm('Tolak permintaan bergabung ini?')">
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
                                            @if ($member->user && $member->user->isNot(auth()->user()))
                                                <form method="POST" action="{{ route('chat.start') }}">
                                                    @csrf
                                                    <input type="hidden" name="user_id" value="{{ $member->user->id }}">
                                                    <button type="submit" class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-emerald-500">
                                                        Chat
                                                    </button>
                                                </form>
                                            @endif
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
