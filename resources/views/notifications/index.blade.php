<x-app-layout>
    <div class="min-h-screen bg-[#f6f4ee] text-slate-900 dark:bg-slate-50 dark:text-slate-900">
        <div class="mx-auto flex w-full max-w-[1500px] flex-col gap-5 px-4 py-5 sm:px-6 lg:flex-row lg:gap-0 lg:px-0 lg:py-0">
            @include(auth()->user()->isPetani() ? 'petani.gapoktan._sidebar' : 'customer._sidebar')

            <main class="min-w-0 flex-1 lg:px-8 lg:py-5">
                <section class="border-b border-slate-100 pb-5 dark:border-slate-100">
                    <h1 class="text-2xl font-bold text-slate-900 dark:text-slate-900">Notifikasi</h1>
                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-500">Aktivitas pesanan dan pesan chat Anda.</p>
                </section>

                <section class="mt-6">
                    <h2 class="mb-3 text-sm font-bold uppercase tracking-wide text-slate-500">Aktivitas Pesanan</h2>
                    <div class="overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-xl shadow-emerald-900/10">
                        @if ($notifications->isEmpty())
                            <div class="p-6 text-sm text-slate-500">Belum ada aktivitas pesanan.</div>
                        @else
                            <ul class="divide-y divide-emerald-100">
                                @foreach ($notifications as $notification)
                                    <li>
                                        <a href="{{ $notification->url ?? '#' }}" class="flex items-center gap-4 px-6 py-4 transition hover:bg-emerald-50/60">
                                            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-emerald-50 text-emerald-600 [&>svg]:h-5 [&>svg]:w-5">{!! $notification->iconSvg() !!}</div>
                                            <div class="min-w-0 flex-1">
                                                <p class="font-bold text-slate-950">{{ $notification->title }}</p>
                                                <p class="mt-1 text-sm text-slate-500">{{ $notification->body }}</p>
                                            </div>
                                            <span class="shrink-0 text-xs font-semibold text-slate-400">{{ $notification->created_at->diffForHumans() }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                    @if ($notifications->hasPages())
                        <div class="mt-4">{{ $notifications->links() }}</div>
                    @endif
                </section>

                <section class="mt-8">
                    <h2 class="mb-3 text-sm font-bold uppercase tracking-wide text-slate-500">Pesan Belum Dibaca</h2>
                    <div class="overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-xl shadow-emerald-900/10">
                        @if ($messages->isEmpty())
                            <div class="p-6 text-sm text-slate-500">Semua pesan sudah dibaca.</div>
                        @else
                            <ul class="divide-y divide-emerald-100">
                                @foreach ($messages as $message)
                                    <li>
                                        <a href="{{ route('chat.show', $message->conversation) }}" class="flex items-center gap-4 px-6 py-4 transition hover:bg-emerald-50/60">
                                            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-2xl bg-emerald-600 text-sm font-bold text-white">
                                                {{ strtoupper(substr($message->sender->name, 0, 1)) }}
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <p class="font-bold text-slate-950">{{ $message->sender->name }}</p>
                                                <p class="mt-1 truncate text-sm text-slate-500">
                                                    {{ $message->body ?: ($message->attachment_path ? 'Mengirim foto' : '') }}
                                                </p>
                                            </div>
                                            <span class="shrink-0 text-xs font-semibold text-slate-400">{{ $message->created_at->diffForHumans() }}</span>
                                            <span class="h-2.5 w-2.5 shrink-0 rounded-full bg-red-500"></span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </section>
            </main>
        </div>
    </div>
</x-app-layout>
