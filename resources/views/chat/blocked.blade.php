<x-app-layout>
    <div class="min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-slate-50 dark:text-slate-900">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include(auth()->user()->isPetani() ? 'petani.gapoktan._sidebar' : 'customer._sidebar')

            <main class="grid min-w-0 flex-1 place-items-center lg:px-8 lg:py-5">
                <div class="mx-auto max-w-md rounded-2xl border border-emerald-100 bg-white p-8 text-center shadow-xl shadow-emerald-900/10">
                    <div class="mx-auto grid h-16 w-16 place-items-center rounded-2xl bg-red-50 text-red-500 [&>svg]:h-8 [&>svg]:w-8"><x-app-icon name="x.svg" /></div>
                    <h1 class="mt-5 text-xl font-bold text-slate-950">Anda dikeluarkan dari grup</h1>
                    <p class="mt-2 text-sm leading-6 text-slate-500">
                        Anda telah dikeluarkan dari grup <span class="font-semibold text-slate-700">{{ $conversation->name }}</span> oleh admin grup.
                        Silakan hubungi admin grup jika ini sebuah kekeliruan.
                    </p>
                    <div class="mt-6 flex flex-col gap-2 sm:flex-row sm:justify-center">
                        @if (auth()->user()->isPetani())
                            <a href="{{ route('petani.gapoktan.index') }}" class="rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-500">
                                Kembali ke Gapoktan
                            </a>
                        @endif
                        <a href="{{ route('chat.index') }}" class="rounded-xl border border-emerald-200 bg-white px-5 py-3 text-sm font-bold text-emerald-700 transition hover:bg-emerald-50">
                            Kembali ke Chat
                        </a>
                    </div>
                </div>
            </main>
        </div>
    </div>
</x-app-layout>
