<x-app-layout>
    <div class="min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-zinc-950 dark:text-zinc-100">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include('petani.gapoktan._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5">
                <section class="border-b border-slate-100 pb-5 dark:border-zinc-800">
                    <a href="{{ route('petani.dashboard') }}" class="text-sm font-semibold text-slate-500 transition hover:text-emerald-600 dark:text-zinc-400">← Kembali ke Beranda</a>
                    <h1 class="mt-3 text-2xl font-bold text-slate-900 dark:text-zinc-100">Ulasan Toko</h1>
                    <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Semua ulasan pembeli untuk produk Anda yang membentuk rating toko.</p>
                </section>

                {{-- Ringkasan rating toko --}}
                <section class="mt-6 flex flex-col gap-4 rounded-2xl border border-amber-100 bg-white p-5 shadow-sm shadow-emerald-900/5 dark:border-zinc-800 dark:bg-zinc-900 sm:flex-row sm:items-center sm:gap-6">
                    <div class="flex items-center gap-4">
                        <div class="grid h-16 w-16 shrink-0 place-items-center rounded-2xl bg-amber-50 text-amber-500 dark:bg-amber-500/10 [&>svg]:h-8 [&>svg]:w-8 [&>svg]:fill-current">
                            {!! file_get_contents(resource_path('icons/star.svg')) !!}
                        </div>
                        <div>
                            <p class="text-3xl font-bold text-slate-950 dark:text-zinc-50">
                                {{ $storeRatingCount > 0 ? number_format($storeRatingAvg, 1) : '-' }}
                                <span class="text-base font-semibold text-slate-400">/ 5</span>
                            </p>
                            <p class="mt-0.5 text-sm text-slate-500 dark:text-zinc-400">
                                {{ $storeRatingCount > 0 ? $storeRatingCount . ' ulasan pembeli' : 'Belum ada ulasan' }}
                            </p>
                        </div>
                    </div>
                    @if ($storeRatingCount > 0)
                        <div class="flex items-center gap-0.5 sm:ml-auto">
                            @for ($i = 1; $i <= 5; $i++)
                                <span class="h-6 w-6 {{ $i <= round($storeRatingAvg) ? 'text-amber-500 [&>svg]:fill-current' : 'text-slate-300 dark:text-zinc-600' }} [&>svg]:h-6 [&>svg]:w-6">
                                    {!! file_get_contents(resource_path('icons/star.svg')) !!}
                                </span>
                            @endfor
                        </div>
                    @endif
                </section>

                {{-- Daftar ulasan --}}
                <section class="mt-5">
                    @forelse ($reviews as $review)
                        <div class="mb-3 rounded-2xl border border-emerald-100 bg-white p-4 dark:border-zinc-800 dark:bg-zinc-900">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-950 dark:text-zinc-50">{{ $review->customer->name ?? 'Pembeli' }}</p>
                                    <p class="mt-0.5 truncate text-sm text-slate-500 dark:text-zinc-400">
                                        {{ $review->product->nama_produk ?? 'Produk dihapus' }} ·
                                        {{ optional($review->created_at)->format('d M Y') }}
                                    </p>
                                </div>
                                <div class="flex items-center gap-0.5">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <span class="h-4 w-4 {{ $i <= $review->rating ? 'text-amber-500 [&>svg]:fill-current' : 'text-slate-300 dark:text-zinc-600' }} [&>svg]:h-4 [&>svg]:w-4">
                                            {!! file_get_contents(resource_path('icons/star.svg')) !!}
                                        </span>
                                    @endfor
                                </div>
                            </div>
                            @if ($review->comment)
                                <p class="mt-3 text-sm leading-6 text-slate-600 dark:text-zinc-400">{{ $review->comment }}</p>
                            @endif
                        </div>
                    @empty
                        <div class="rounded-2xl border border-dashed border-emerald-200 bg-emerald-50/70 p-6 dark:border-zinc-700 dark:bg-emerald-500/10">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
                                <div class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-white text-amber-500 shadow-sm dark:bg-zinc-900 [&>svg]:h-7 [&>svg]:w-7 [&>svg]:fill-current"><span>{!! file_get_contents(resource_path('icons/star.svg')) !!}</span></div>
                                <div>
                                    <p class="font-bold text-slate-950 dark:text-zinc-50">Belum ada ulasan</p>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-zinc-400">Ulasan dari pembeli yang menyelesaikan pesanan produk Anda akan muncul di sini.</p>
                                </div>
                            </div>
                        </div>
                    @endforelse

                    @if ($reviews->hasPages())
                        <div class="mt-5">{{ $reviews->links() }}</div>
                    @endif
                </section>
            </main>
        </div>
    </div>
</x-app-layout>
