<x-app-layout>
    <div class="min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-zinc-950 dark:text-zinc-100">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include('petani.gapoktan._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5">
                <section class="border-b border-slate-100 pb-5 dark:border-zinc-800">
                    <a href="{{ route('petani.gapoktan.index') }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600 dark:text-zinc-400">← Kembali ke Gapoktan</a>
                    <h1 class="mt-3 text-2xl font-bold text-slate-900 dark:text-zinc-100">Daftar Jadi Ketua Gapoktan</h1>
                    <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Buat komunitas Gapoktan baru dan undang petani lain sebagai anggota.</p>
                </section>

                @php $ketua = auth()->user(); @endphp

                @error('lokasi')
                    <div class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm font-semibold text-amber-800">
                        {{ $message }}
                        <a href="{{ route('profile.edit') }}" class="font-bold underline">Lengkapi profil sekarang</a>
                    </div>
                @enderror

                <form method="POST" action="{{ route('petani.gapoktan.store') }}" class="mt-6 rounded-2xl border border-emerald-100 bg-white p-6 shadow-xl shadow-emerald-900/10 dark:border-zinc-800 dark:bg-zinc-900">
                    @csrf
                    <div class="grid gap-5 md:grid-cols-2">
                        <div class="md:col-span-2">
                            <label for="nama_gapoktan" class="text-sm font-bold text-slate-700">Nama Gapoktan</label>
                            <input id="nama_gapoktan" name="nama_gapoktan" value="{{ old('nama_gapoktan') }}" class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" required>
                            @error('nama_gapoktan')<p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="deskripsi" class="text-sm font-bold text-slate-700">Deskripsi</label>
                            <textarea id="deskripsi" name="deskripsi" rows="4" class="mt-2 w-full rounded-xl border-emerald-100 bg-white px-4 py-3 text-slate-900 shadow-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('deskripsi') }}</textarea>
                            @error('deskripsi')<p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="md:col-span-2">
                            <p class="text-sm font-bold text-slate-700">Lokasi Gapoktan</p>
                            <p class="mt-1 text-xs text-slate-500">Otomatis mengikuti lokasi pada profil Anda sebagai ketua. Untuk mengubahnya, perbarui <a href="{{ route('profile.edit') }}" class="font-bold text-emerald-700 underline">profil</a> Anda.</p>
                            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                                @foreach ([
                                    'Provinsi' => $ketua->provinsi,
                                    'Kabupaten/Kota' => $ketua->kabupaten_kota,
                                    'Kecamatan' => $ketua->kecamatan,
                                    'Desa' => $ketua->desa_kelurahan,
                                ] as $label => $value)
                                    <div class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3">
                                        <p class="text-xs font-bold uppercase text-slate-500">{{ $label }}</p>
                                        <p class="mt-1 font-semibold {{ $value ? 'text-slate-900' : 'text-amber-600' }}">{{ $value ?: 'Belum diisi' }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                        <a href="{{ route('petani.gapoktan.index') }}" class="inline-flex justify-center rounded-xl border border-emerald-200 px-5 py-3 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50">Batal</a>
                        <button type="submit" class="inline-flex justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">Buat Gapoktan</button>
                    </div>
                </form>
            </main>
        </div>
    </div>
</x-app-layout>
